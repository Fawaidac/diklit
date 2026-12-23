<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Throwable;

class SoedikPendidikanService
{
    /**
     * Fetch active clinical student and KSM/Stase/Lab statistics from the `soedik` database.
     *
     * @return array<string, mixed>
     */
    public function getStats(): array
    {
        $enabled = filter_var(config('database.connections.soedik.enabled', true), FILTER_VALIDATE_BOOL);

        if ($enabled) {
            try {
                [$institusiStats, $ksmStats] = $this->queryLiveDatabase();

                return $this->formatStats($institusiStats, $ksmStats, true);
            } catch (Throwable) {
                // Fall back to reference dataset when remote `soedik` host is unreachable.
            }
        }

        return $this->formatStats($this->fallbackInstitusiStats(), $this->fallbackKsmStats(), false);
    }

    /**
     * @return array{0: array<int, array{label: string, full: string, count: int}>, 1: array<int, array{label: string, full: string, count: int}>}
     */
    private function queryLiveDatabase(): array
    {
        $conn = DB::connection('soedik');

        $instRows = $conn->select(
            "select institusi.singkatan as institusi, count(*) as jum
             from biodata, institusi, fakultas, det_pendataan, pendataan
             where biodata.fakultas_id = fakultas.id
               and fakultas.institusi_id = institusi.id
               and pendataan.id = det_pendataan.pendataan_id
               and det_pendataan.nim = biodata.nim
               and status = 'disetujui'
               and kuisioner = ''
               and biodata.nim not in (select nim from preyudisium where ket = 'L')
               and pradik = 'N'
             group by institusi.id, institusi.singkatan, institusi.nama
             order by institusi.nama"
        );

        $groupedInst = [];
        foreach ($instRows as $row) {
            $short = trim((string) $row->institusi);
            $count = (int) $row->jum;
            $key = 'Ins. ' . $short;
            if (! isset($groupedInst[$key])) {
                $groupedInst[$key] = [
                    'label' => str_replace('_', ' ', $short),
                    'full' => $key,
                    'count' => $count,
                ];
            } else {
                $groupedInst[$key]['count'] += $count;
            }
        }

        $ksmRows = $conn->select(
            "select ksm, count(nim) as jum
             from (
                 select nim, ksm
                 from det_pendataan, pendataan
                 where pendataan.id = det_pendataan.pendataan_id
                   and status = 'disetujui'
                   and kuisioner = ''
                 group by nim, ksm
             ) as jadwal
             group by ksm
             order by ksm"
        );

        $groupedKsm = [];
        foreach ($ksmRows as $row) {
            $rawName = trim((string) $row->ksm);
            $count = (int) $row->jum;
            $key = 'KSM. ' . $rawName;
            if (! isset($groupedKsm[$key])) {
                $groupedKsm[$key] = [
                    'label' => $rawName,
                    'full' => $key,
                    'count' => $count,
                ];
            } else {
                $groupedKsm[$key]['count'] += $count;
            }
        }

        return [array_values($groupedInst), array_values($groupedKsm)];
    }

    /**
     * @param  array<int, array{label: string, full: string, count: int}>  $institusiStats
     * @param  array<int, array{label: string, full: string, count: int}>  $ksmStats
     * @return array<string, mixed>
     */
    private function formatStats(array $institusiStats, array $ksmStats, bool $isLive): array
    {
        $totalMahasiswaAktif = (int) array_sum(array_column($institusiStats, 'count'));
        $totalKsmPenempatan = (int) array_sum(array_column($ksmStats, 'count'));

        $instMaxVal = ! empty($institusiStats) ? max(array_column($institusiStats, 'count')) : 0;
        $ksmMaxVal = ! empty($ksmStats) ? max(array_column($ksmStats, 'count')) : 0;

        [$instScaleMax, $instTicks] = $this->buildAxis($instMaxVal, 5, 100);
        [$ksmScaleMax, $ksmTicks] = $this->buildAxis($ksmMaxVal, 4, 100);

        $instPeak = collect($institusiStats)->sortByDesc('count')->first() ?? ['full' => '-', 'count' => 0];
        $ksmPeak = collect($ksmStats)->sortByDesc('count')->first() ?? ['full' => '-', 'count' => 0];

        return [
            'isLive' => $isLive,
            'institusiStats' => $institusiStats,
            'ksmStats' => $ksmStats,
            'instCount' => count($institusiStats),
            'ksmCount' => count($ksmStats),
            'totalMahasiswaAktif' => $totalMahasiswaAktif,
            'totalKsmPenempatan' => $totalKsmPenempatan,
            'instScaleMax' => $instScaleMax,
            'ksmScaleMax' => $ksmScaleMax,
            'instTicks' => $instTicks,
            'ksmTicks' => $ksmTicks,
            'instPeakCount' => (int) $instPeak['count'],
            'ksmPeakCount' => (int) $ksmPeak['count'],
            'instPeakReadout' => $instPeak['count'] > 0
                ? $instPeak['full'] . ' (' . number_format($instPeak['count'], 0, ',', '.') . ')'
                : 'Belum ada data',
            'ksmPeakReadout' => $ksmPeak['count'] > 0
                ? $ksmPeak['full'] . ' (' . number_format($ksmPeak['count'], 0, ',', '.') . ')'
                : 'Belum ada data',
        ];
    }

    /**
     * @return array{0: int, 1: array<int, int>}
     */
    private function buildAxis(int $maxValue, int $intervals, int $minCeiling): array
    {
        $max = max($minCeiling, $maxValue);
        $magnitude = (int) pow(10, floor(log10($max)));
        $stepUnit = max($intervals, (int) ($magnitude / 2));
        $ceiling = (int) (ceil($max / $stepUnit) * $stepUnit);

        if ($ceiling % $intervals !== 0) {
            $ceiling = (int) (ceil($ceiling / $intervals) * $intervals);
        }

        $step = (int) ($ceiling / $intervals);
        $ticks = [];
        for ($i = $intervals; $i >= 0; $i--) {
            $ticks[] = $i * $step;
        }

        return [$ceiling, $ticks];
    }

    /**
     * @return array<int, array{label: string, full: string, count: int}>
     */
    private function fallbackInstitusiStats(): array
    {
        return [
            ['label' => 'Rustida', 'full' => 'Ins. Rustida', 'count' => 1],
            ['label' => 'Poltekkes Jember', 'full' => 'Ins. Poltekkes Jember', 'count' => 9],
            ['label' => 'POLTEKKES Malang', 'full' => 'Ins. POLTEKKES_Malang', 'count' => 12],
            ['label' => 'POLTEKKES Surabaya', 'full' => 'Ins. POLTEKKES_Surabaya', 'count' => 5],
            ['label' => 'STIKES Al Qodiri', 'full' => 'Ins. STIKES_Al_Qodiri', 'count' => 124],
            ['label' => 'STIKES dr.Soebandi', 'full' => 'Ins. STIKES_dr.Soebandi', 'count' => 49],
            ['label' => 'UNAIR', 'full' => 'Ins. UNAIR', 'count' => 3],
            ['label' => 'UNIBO', 'full' => 'Ins. UNIBO', 'count' => 16],
            ['label' => 'UNEJ', 'full' => 'Ins. UNEJ', 'count' => 9010],
            ['label' => 'UNMUH Jember', 'full' => 'Ins. UNMUH_Jember', 'count' => 72],
            ['label' => 'USB Solo', 'full' => 'Ins. USB_Solo', 'count' => 8],
            ['label' => 'UBAYA', 'full' => 'Ins. UBAYA', 'count' => 2],
            ['label' => 'UWKS', 'full' => 'Ins. UWKS', 'count' => 133],
        ];
    }

    /**
     * @return array<int, array{label: string, full: string, count: int}>
     */
    private function fallbackKsmStats(): array
    {
        return [
            ['label' => 'ANES', 'full' => 'KSM. ANES', 'count' => 608],
            ['label' => 'BED', 'full' => 'KSM. BED', 'count' => 557],
            ['label' => 'FOR', 'full' => 'KSM. FOR', 'count' => 744],
            ['label' => 'FRM', 'full' => 'KSM. FRM', 'count' => 14],
            ['label' => 'Gadar & Kritis', 'full' => 'KSM. Gadar & Kritis', 'count' => 5],
            ['label' => 'GIZ', 'full' => 'KSM. GIZ', 'count' => 21],
            ['label' => 'IGD', 'full' => 'KSM. IGD', 'count' => 20],
            ['label' => 'INT', 'full' => 'KSM. INT', 'count' => 504],
            ['label' => 'Keperawatan Bedah', 'full' => 'KSM. Keperawatan Bedah', 'count' => 4],
            ['label' => 'Keperawatan', 'full' => 'KSM. Keperawatan', 'count' => 69],
            ['label' => 'Kep. Manajemen', 'full' => 'KSM. Keperawatan Manajemen', 'count' => 24],
            ['label' => 'Kep. Anak', 'full' => 'KSM. Keperawatan Anak', 'count' => 20],
            ['label' => 'KULKEL', 'full' => 'KSM. KULKEL', 'count' => 609],
            ['label' => 'MATA', 'full' => 'KSM. MATA', 'count' => 586],
            ['label' => 'Maternitas', 'full' => 'KSM. Maternitas', 'count' => 20],
            ['label' => 'NEU', 'full' => 'KSM. NEU', 'count' => 455],
            ['label' => 'OBG', 'full' => 'KSM. OBG', 'count' => 574],
            ['label' => 'PED', 'full' => 'KSM. PED', 'count' => 549],
            ['label' => 'PK', 'full' => 'KSM. PK', 'count' => 3],
            ['label' => 'PSI', 'full' => 'KSM. PSI', 'count' => 626],
            ['label' => 'RAD', 'full' => 'KSM. RAD', 'count' => 615],
            ['label' => 'SBD', 'full' => 'KSM. SBD', 'count' => 245],
            ['label' => 'THT', 'full' => 'KSM. THT', 'count' => 468],
        ];
    }
}
