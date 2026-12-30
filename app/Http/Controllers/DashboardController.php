<?php

namespace App\Http\Controllers;

use App\Models\MagangRegistration;
use App\Models\Pelatihan;
use App\Models\PelatihanRegistration;
use App\Models\PenelitianRegistration;
use App\Services\SoedikPendidikanService;
use App\Support\RegistrationStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Display the Diklit overview dashboard with real revenue and participant statistics.
     */
    public function index(Request $request, SoedikPendidikanService $soedikService): View
    {
        [$period, $rangeStart, $rangeEnd, $periodLabel] = $this->resolvePeriod($request);

        $revenueStatuses = RegistrationStatus::revenueStatuses();
        $activeStatuses = RegistrationStatus::activeParticipantStatuses();

        try {
            $pelatihanRows = PelatihanRegistration::query()
                ->select(['id', 'status', 'payment_amount', 'registered_at', 'created_at'])
                ->whereRaw('COALESCE(registered_at, created_at) BETWEEN ? AND ?', [
                    $rangeStart->toDateTimeString(),
                    $rangeEnd->toDateTimeString(),
                ])
                ->get()
                ->map(fn (PelatihanRegistration $row): array => [
                    'status' => $row->status,
                    'amount' => (int) $row->payment_amount,
                    'date' => Carbon::parse($row->registered_at ?? $row->created_at),
                ]);

            $magangRows = MagangRegistration::query()
                ->select(['id', 'category', 'participant_count', 'status', 'fee', 'target_location', 'created_at'])
                ->whereBetween('created_at', [$rangeStart, $rangeEnd])
                ->get()
                ->map(fn (MagangRegistration $row): array => [
                    'category' => $row->category ?: MagangRegistration::CATEGORY_MANDIRI,
                    'participant_count' => (int) ($row->participant_count ?: 1),
                    'status' => $row->status,
                    'amount' => (int) $row->fee,
                    'target_location' => $row->target_location,
                    'date' => Carbon::parse($row->created_at),
                ]);

            $penelitianRows = PenelitianRegistration::query()
                ->select(['id', 'status', 'payment_amount', 'registered_at', 'created_at'])
                ->whereRaw('COALESCE(registered_at, created_at) BETWEEN ? AND ?', [
                    $rangeStart->toDateTimeString(),
                    $rangeEnd->toDateTimeString(),
                ])
                ->get()
                ->map(fn (PenelitianRegistration $row): array => [
                    'status' => $row->status,
                    'amount' => (int) $row->payment_amount,
                    'date' => Carbon::parse($row->registered_at ?? $row->created_at),
                ]);

            $totalPrograms = Pelatihan::query()->count();
            $openPrograms = Pelatihan::query()->openForRegistration()->get(['id', 'quota']);
            $openProgramsCount = $openPrograms->count();
            $openQuota = (int) $openPrograms->sum('quota');
        } catch (Throwable) {
            $pelatihanRows = collect();
            $magangRows = collect();
            $penelitianRows = collect();
            $totalPrograms = 0;
            $openProgramsCount = 0;
            $openQuota = 0;
        }

        // Revenue only includes verified & realized registrations (Menunggu & Ditolak excluded).
        $pelatihanRevenue = $this->sumAmountByStatuses($pelatihanRows, $revenueStatuses);
        $magangRevenue = $this->sumAmountByStatuses($magangRows, $revenueStatuses);
        $penelitianRevenue = $this->sumAmountByStatuses($penelitianRows, $revenueStatuses);
        $totalRevenue = $pelatihanRevenue + $magangRevenue + $penelitianRevenue;

        $pendingRevenue = $this->sumAmountByStatuses($pelatihanRows, [RegistrationStatus::MENUNGGU])
            + $this->sumAmountByStatuses($magangRows, [RegistrationStatus::MENUNGGU])
            + $this->sumAmountByStatuses($penelitianRows, [RegistrationStatus::MENUNGGU]);

        $verifiedRevenueRows = $pelatihanRows
            ->concat($magangRows)
            ->concat($penelitianRows)
            ->filter(fn (array $row): bool => in_array($row['status'], $revenueStatuses, true))
            ->values();

        [$trendBars, $trendAxis, $trendPeakLabel] = $this->buildTrendData(
            $verifiedRevenueRows,
            $period,
            $rangeStart,
            $rangeEnd
        );

        [$donutSegments, $revenueBreakdown] = $this->buildRevenueBreakdown(
            $pelatihanRevenue,
            $magangRevenue,
            $penelitianRevenue,
            $totalRevenue
        );

        $pelatihanStats = $this->buildPelatihanStats(
            $pelatihanRows,
            $activeStatuses,
            $totalPrograms,
            $openProgramsCount,
            $openQuota
        );
        $penelitianStats = $this->buildPenelitianStats($penelitianRows, $activeStatuses);
        $magangStats = $this->buildMagangStats($magangRows, $activeStatuses);
        $pendidikanStats = $soedikService->getStats();

        return view('dashboard.index', [
            'period' => $period,
            'periodLabel' => $periodLabel,
            'startDateInput' => $rangeStart->toDateString(),
            'endDateInput' => $rangeEnd->toDateString(),
            'totalRevenue' => $totalRevenue,
            'totalRevenueFormatted' => $this->formatRupiah($totalRevenue),
            'totalRevenueCompact' => $this->formatCompactRupiah($totalRevenue),
            'pendingRevenueFormatted' => $this->formatRupiah($pendingRevenue),
            'trendBars' => $trendBars,
            'trendAxis' => $trendAxis,
            'trendPeakLabel' => $trendPeakLabel,
            'donutSegments' => $donutSegments,
            'revenueBreakdown' => $revenueBreakdown,
            'pelatihanStats' => $pelatihanStats,
            'penelitianStats' => $penelitianStats,
            'magangStats' => $magangStats,
            'pendidikanStats' => $pendidikanStats,
        ]);
    }

    /**
     * @return array{0: string, 1: Carbon, 2: Carbon, 3: string}
     */
    private function resolvePeriod(Request $request): array
    {
        $period = (string) $request->query('period', 'month');
        if (! in_array($period, ['month', 'year', 'range'], true)) {
            $period = 'month';
        }

        if ($period === 'year') {
            $start = now()->startOfYear()->startOfDay();
            $end = now()->endOfYear()->endOfDay();

            return ['year', $start, $end, 'Tahun ' . $start->year];
        }

        if ($period === 'range') {
            $start = $this->safeParseDate($request->query('start_date')) ?? now()->startOfMonth();
            $end = $this->safeParseDate($request->query('end_date')) ?? now()->endOfMonth();

            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }

            $start = $start->copy()->startOfDay();
            $end = $end->copy()->endOfDay();
            $label = $start->translatedFormat('d M Y') . ' – ' . $end->translatedFormat('d M Y');

            return ['range', $start, $end, $label];
        }

        $start = now()->startOfMonth()->startOfDay();
        $end = now()->endOfMonth()->endOfDay();

        return ['month', $start, $end, $start->translatedFormat('F Y')];
    }

    private function safeParseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse(trim($value));
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $statuses
     */
    private function sumAmountByStatuses(Collection $rows, array $statuses): int
    {
        return (int) $rows
            ->filter(fn (array $row): bool => in_array($row['status'], $statuses, true))
            ->sum('amount');
    }

    /**
     * @param  Collection<int, array{status: string, amount: int, date: Carbon}>  $rows
     * @return array{0: array<int, array<string, mixed>>, 1: array{top: string, mid: string}, 2: string}
     */
    private function buildTrendData(
        Collection $rows,
        string $period,
        CarbonInterface $rangeStart,
        CarbonInterface $rangeEnd
    ): array {
        $buckets = [];
        $today = now();

        if ($period === 'year' || $rangeStart->diffInDays($rangeEnd) > 45) {
            $cursor = $rangeStart->copy()->startOfMonth();
            $limit = $rangeEnd->copy()->startOfMonth();
            $multiYear = $cursor->year !== $limit->year;

            while ($cursor->lte($limit)) {
                $bucketStart = $cursor->copy()->startOfMonth();
                $bucketEnd = $cursor->copy()->endOfMonth();
                $buckets[] = [
                    'label' => $multiYear ? $cursor->translatedFormat('M y') : $cursor->translatedFormat('M'),
                    'start' => $bucketStart,
                    'end' => $bucketEnd,
                    'isCurrent' => $today->between($bucketStart, $bucketEnd),
                    'amount' => 0,
                ];
                $cursor->addMonth();
            }
        } elseif ($rangeStart->diffInDays($rangeEnd) <= 14) {
            $cursor = $rangeStart->copy()->startOfDay();
            $limit = $rangeEnd->copy()->startOfDay();

            while ($cursor->lte($limit)) {
                $bucketStart = $cursor->copy()->startOfDay();
                $bucketEnd = $cursor->copy()->endOfDay();
                $buckets[] = [
                    'label' => $cursor->translatedFormat('d M'),
                    'start' => $bucketStart,
                    'end' => $bucketEnd,
                    'isCurrent' => $today->between($bucketStart, $bucketEnd),
                    'amount' => 0,
                ];
                $cursor->addDay();
            }
        } else {
            // Split 15-45 day windows (including default "Bulan ini") into 7-day intervals.
            $cursor = $rangeStart->copy()->startOfDay();
            $limit = $rangeEnd->copy()->endOfDay();

            while ($cursor->lte($limit)) {
                $bucketStart = $cursor->copy()->startOfDay();
                $bucketEnd = $cursor->copy()->addDays(6)->endOfDay();
                if ($bucketEnd->gt($limit)) {
                    $bucketEnd = $limit->copy();
                }

                $buckets[] = [
                    'label' => $bucketStart->format('d') . '–' . $bucketEnd->format('d M'),
                    'start' => $bucketStart,
                    'end' => $bucketEnd,
                    'isCurrent' => $today->between($bucketStart, $bucketEnd),
                    'amount' => 0,
                ];
                $cursor->addDays(7);
            }
        }

        foreach ($rows as $row) {
            foreach ($buckets as &$bucket) {
                if ($row['date']->between($bucket['start'], $bucket['end'])) {
                    $bucket['amount'] += $row['amount'];
                    break;
                }
            }
            unset($bucket);
        }

        $maxAmount = max(0, ...array_map(fn (array $b): int => $b['amount'], $buckets));
        $scaleMax = $this->niceCeiling($maxAmount);

        $peakBucket = collect($buckets)->sortByDesc('amount')->first();
        $peakLabel = $peakBucket && $peakBucket['amount'] > 0
            ? $peakBucket['label'] . ': ' . $this->formatCompactRupiah($peakBucket['amount'])
            : 'Belum ada pemasukan';

        $bars = array_map(function (array $bucket) use ($scaleMax, $maxAmount): array {
            $amount = $bucket['amount'];
            $height = $amount > 0
                ? max(8, (int) round(($amount / $scaleMax) * 100))
                : 0;

            $isPeak = $maxAmount > 0 && $amount === $maxAmount;
            $barClass = $isPeak
                ? 'bar-hatched-pink border border-brand-pink'
                : ($amount > 0 ? 'bg-brand-pink-tint border border-brand-pink' : 'bg-light-surface-container-high');

            $labelClass = ($isPeak || $bucket['isCurrent'])
                ? 'text-light-primary'
                : 'text-light-on-surface-variant';

            return [
                'label' => $bucket['label'],
                'amount' => $amount,
                'formatted' => $this->formatRupiah($amount),
                'compact' => $amount > 0 ? $this->formatCompactRupiah($amount) : 'Rp 0',
                'isPeak' => $isPeak,
                'height' => min(100, $height),
                'barClass' => $barClass,
                'labelClass' => $labelClass,
            ];
        }, $buckets);

        $axis = [
            'top' => $this->formatCompactRupiah($scaleMax),
            'mid' => $this->formatCompactRupiah((int) round($scaleMax / 2)),
        ];

        return [$bars, $axis, $peakLabel];
    }

    private function niceCeiling(int $maxAmount): int
    {
        if ($maxAmount <= 0) {
            return 1_000_000;
        }

        $magnitude = (int) pow(10, floor(log10($maxAmount)));
        $normalized = $maxAmount / $magnitude;

        $step = match (true) {
            $normalized <= 1 => 1,
            $normalized <= 2 => 2,
            $normalized <= 3 => 3,
            $normalized <= 5 => 5,
            default => 10,
        };

        return $step * $magnitude;
    }

    /**
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, array<string, mixed>>}
     */
    private function buildRevenueBreakdown(
        int $pelatihanRevenue,
        int $magangRevenue,
        int $penelitianRevenue,
        int $totalRevenue
    ): array {
        $circumference = 603.2;

        $categories = [
            [
                'key' => 'pelatihan',
                'label' => 'Pelatihan',
                'amount' => $pelatihanRevenue,
                'stroke' => 'rgb(var(--color-brand-pink))',
                'dotClass' => 'bg-brand-pink',
                'isDummy' => false,
            ],
            [
                'key' => 'magang',
                'label' => 'Magang',
                'amount' => $magangRevenue,
                'stroke' => 'rgb(var(--color-primary))',
                'dotClass' => 'bg-light-primary',
                'isDummy' => false,
            ],
            [
                'key' => 'penelitian',
                'label' => 'Penelitian',
                'amount' => $penelitianRevenue,
                'stroke' => 'rgb(var(--color-outline))',
                'dotClass' => 'bg-light-outline',
                'isDummy' => false,
            ],
        ];

        $nonZero = array_values(array_filter($categories, fn (array $c): bool => $c['amount'] > 0));
        $segmentCount = count($nonZero);
        $gap = $segmentCount > 1 ? 8.0 : 0.0;
        $usableLength = max(0.0, $circumference - ($gap * $segmentCount));

        $donutSegments = [];
        $offset = 0.0;

        foreach ($nonZero as $idx => $item) {
            $ratio = $totalRevenue > 0 ? ($item['amount'] / $totalRevenue) : 0.0;
            $dash = round($usableLength * $ratio, 1);

            $donutSegments[] = [
                'label' => $item['label'],
                'percent' => (int) round($ratio * 100),
                'stroke' => $item['stroke'],
                'dash' => $dash,
                'offset' => round(-$offset, 1),
                'delay' => 220 + ($idx * 80),
            ];

            $offset += $dash + $gap;
        }

        $breakdown = [
            [
                'label' => 'Magang',
                'dotClass' => 'bg-light-primary',
                'value' => $this->formatCompactRupiah($magangRevenue),
                'share' => $totalRevenue > 0 ? round(($magangRevenue / $totalRevenue) * 100) . '%' : '0%',
                'isDummy' => false,
            ],
            [
                'label' => 'Penelitian',
                'dotClass' => 'bg-light-outline',
                'value' => $this->formatCompactRupiah($penelitianRevenue),
                'share' => $totalRevenue > 0 ? round(($penelitianRevenue / $totalRevenue) * 100) . '%' : '0%',
                'isDummy' => false,
            ],
            [
                'label' => 'Pendidikan',
                'dotClass' => 'bg-brand-pink-tint border border-brand-pink',
                'value' => 'Dummy',
                'share' => 'Segera Hadir',
                'isDummy' => true,
            ],
            [
                'label' => 'Pelatihan',
                'dotClass' => 'bg-brand-pink',
                'value' => $this->formatCompactRupiah($pelatihanRevenue),
                'share' => $totalRevenue > 0 ? round(($pelatihanRevenue / $totalRevenue) * 100) . '%' : '0%',
                'isDummy' => false,
            ],
        ];

        return [$donutSegments, $breakdown];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $activeStatuses
     * @return array<string, int|string>
     */
    private function buildPelatihanStats(
        Collection $rows,
        array $activeStatuses,
        int $totalPrograms,
        int $openProgramsCount,
        int $openQuota
    ): array {
        $active = $rows->filter(fn (array $r): bool => in_array($r['status'], $activeStatuses, true))->count();
        $pending = $rows->where('status', RegistrationStatus::MENUNGGU)->count();
        $completed = $rows->where('status', RegistrationStatus::SELESAI)->count();
        $occupancyPercent = $openQuota > 0
            ? min(100, (int) round(($active / $openQuota) * 100))
            : ($active > 0 ? 100 : 0);

        return [
            'active' => $active,
            'pending' => $pending,
            'completed' => $completed,
            'totalPrograms' => $totalPrograms,
            'openPrograms' => $openProgramsCount,
            'openQuota' => $openQuota,
            'occupancyPercent' => $occupancyPercent,
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $activeStatuses
     * @return array<string, int>
     */
    private function buildPenelitianStats(Collection $rows, array $activeStatuses): array
    {
        $active = $rows->filter(fn (array $r): bool => in_array($r['status'], $activeStatuses, true))->count();
        $pending = $rows->where('status', RegistrationStatus::MENUNGGU)->count();
        $completed = $rows->where('status', RegistrationStatus::SELESAI)->count();
        $denominator = $active + $completed + $pending;
        $activePercent = $denominator > 0 ? (int) round(($active / $denominator) * 100) : 0;

        return [
            'active' => $active,
            'pending' => $pending,
            'completed' => $completed,
            'activePercent' => $activePercent,
        ];
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $activeStatuses
     * @return array<string, mixed>
     */
    private function buildMagangStats(Collection $rows, array $activeStatuses): array
    {
        $activeRows = $rows->filter(fn (array $r): bool => in_array($r['status'], $activeStatuses, true));
        $active = (int) $activeRows->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1));
        $activeMandiri = (int) $activeRows
            ->where('category', MagangRegistration::CATEGORY_MANDIRI)
            ->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1));
        $activeMitra = (int) $activeRows
            ->where('category', MagangRegistration::CATEGORY_MITRA)
            ->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1));
        $pending = (int) $rows
            ->where('status', RegistrationStatus::MENUNGGU)
            ->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1));
        $completed = (int) $rows
            ->where('status', RegistrationStatus::SELESAI)
            ->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1));
        $denominator = $active + $completed + $pending;
        $activePercent = $denominator > 0 ? (int) round(($active / $denominator) * 100) : 0;

        $topLocations = $activeRows
            ->groupBy('target_location')
            ->map(fn (Collection $group, string $location): array => [
                'location' => $location,
                'count' => (int) $group->sum(fn (array $r): int => (int) ($r['participant_count'] ?? 1)),
            ])
            ->sortByDesc('count')
            ->take(3)
            ->values()
            ->all();

        $activeUnits = $activeRows->pluck('target_location')->filter()->unique()->count();

        return [
            'active' => $active,
            'activeMandiri' => $activeMandiri,
            'activeMitra' => $activeMitra,
            'pending' => $pending,
            'completed' => $completed,
            'activeUnits' => $activeUnits,
            'activePercent' => $activePercent,
            'topLocations' => $topLocations,
        ];
    }

    private function formatRupiah(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    private function formatCompactRupiah(int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 2, ',', '.') . ' M';
        }

        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . ' Jt';
        }

        if ($amount >= 1_000) {
            return 'Rp ' . number_format($amount / 1_000, 0, ',', '.') . ' Rb';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
