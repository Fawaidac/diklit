@php
    $isMonth = ($period ?? 'month') === 'month';
    $isYear = ($period ?? 'month') === 'year';
    $isRange = ($period ?? 'month') === 'range';

    $activeTabClass = 'px-3 py-1.5 rounded-md bg-light-primary-container text-white font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap';
    $inactiveTabClass = 'px-3 py-1.5 rounded-md text-light-on-surface-variant font-label text-label-md transition-colors duration-state-change ease-state-change hover:text-light-on-surface whitespace-nowrap';
    $barCount = max(1, count($trendBars ?? []));
@endphp

<!-- Left Panel: Pendapatan Diklat Stats (8 cols) -->
<article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated"
    class="animate-enter stagger-2 lg:col-span-8 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col justify-between gap-gutter-lg h-full transition-shadow duration-surface-enter ease-surface-enter hover:shadow-card-hover">
    <!-- Card Header -->
    <header class="flex flex-col gap-gutter-sm">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-md">
                <div
                    class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md">payments</span>
                </div>
                <div class="flex flex-col">
                    <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                        Pendapatan Diklat
                    </h2>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                        Pemasukan terverifikasi (Pelatihan, Magang, Penelitian) &middot; {{ $periodLabel }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-gutter-sm">
                <!-- Eye Visibility Toggle -->
                <button id="btn-toggle-visibility" type="button" aria-label="Sembunyikan nominal pendapatan"
                    aria-pressed="false"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md transition-colors duration-state-change ease-state-change hover:bg-brand-pink-tint">
                    <span id="icon-visibility" class="material-symbols-outlined text-title-md"
                        aria-hidden="true">visibility</span>
                    <span id="label-visibility" data-design-text-token="label-md">Sembunyikan</span>
                </button>

                <!-- Period Segmented Toggle -->
                <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal">
                    <div role="tablist" aria-label="Periode pendapatan"
                        class="inline-flex flex-wrap items-center p-1 rounded-lg bg-light-surface-container-low border border-light-outline-variant gap-1">
                        <a href="{{ route('dashboard', ['period' => 'month']) }}" id="period-month"
                            aria-current="{{ $isMonth ? 'page' : 'false' }}"
                            class="{{ $isMonth ? $activeTabClass : $inactiveTabClass }}">
                            <span data-design-text-token="label-md">Bulan ini</span>
                        </a>
                        <a href="{{ route('dashboard', ['period' => 'year']) }}" id="period-year"
                            aria-current="{{ $isYear ? 'page' : 'false' }}"
                            class="{{ $isYear ? $activeTabClass : $inactiveTabClass }}">
                            <span data-design-text-token="label-md">Tahun ini</span>
                        </a>
                        <button type="button" id="btn-toggle-date-range"
                            aria-expanded="{{ $isRange ? 'true' : 'false' }}"
                            class="inline-flex items-center gap-1 {{ $isRange ? $activeTabClass : $inactiveTabClass }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">date_range</span>
                            <span data-design-text-token="label-md">Rentang Tanggal</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collapsible Date Range Filter -->
        <form id="dashboard-date-range-form" method="GET" action="{{ route('dashboard') }}"
            {{ $isRange ? '' : 'hidden' }}
            class="rounded-lg border border-light-outline-variant/70 bg-light-surface-container-low/70 p-3 flex flex-wrap items-end gap-2.5">
            <input type="hidden" name="period" value="range">
            <div class="flex flex-col gap-1 flex-1 min-w-[140px]">
                <label for="filter-start-date" class="font-label text-label-sm text-light-on-surface-variant">Dari Tanggal</label>
                <input id="filter-start-date" type="date" name="start_date" value="{{ $startDateInput }}" required
                    class="h-9 px-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest font-mono text-body-sm text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            </div>
            <div class="flex flex-col gap-1 flex-1 min-w-[140px]">
                <label for="filter-end-date" class="font-label text-label-sm text-light-on-surface-variant">Sampai Tanggal</label>
                <input id="filter-end-date" type="date" name="end_date" value="{{ $endDateInput }}" required
                    class="h-9 px-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest font-mono text-body-sm text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                    class="h-9 px-4 rounded-md bg-light-primary-container text-white font-label text-label-md hover:opacity-95 transition-opacity inline-flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">filter_alt</span>
                    <span>Terapkan</span>
                </button>
                @if (! $isMonth)
                    <a href="{{ route('dashboard', ['period' => 'month']) }}"
                        class="h-9 px-3 rounded-md border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-md text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary inline-flex items-center">
                        Bulan ini
                    </a>
                @endif
            </div>
        </form>
    </header>

    <!-- Main Rupiah Revenue Summary Banner -->
    <div
        class="rounded-lg bg-brand-pink-soft p-gutter-lg flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">
                Total Pendapatan Terverifikasi
            </span>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span id="total-diklat-val" data-sensitive-amount="" data-actual-val="{{ $totalRevenueFormatted }}"
                    data-masked="Rp •••.•••.•••" data-design-text-token="display-lg"
                    class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface tabular-nums">
                    {{ $totalRevenueFormatted }}
                </span>
            </div>
            <span class="font-body text-body-sm text-light-on-primary-container/85">
                Menunggu verifikasi (belum masuk):
                <strong data-sensitive-amount="" data-actual-val="{{ $pendingRevenueFormatted }}"
                    data-masked="Rp •••.•••" class="tabular-nums">{{ $pendingRevenueFormatted }}</strong>
            </span>
        </div>
    </div>

    <!-- Period Revenue Trend Bars -->
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">
                Tren Pendapatan ({{ $periodLabel }})
            </span>
            <span id="trend-hover-readout" data-sensitive-amount="" data-actual-val="{{ $trendPeakLabel }}"
                data-default-val="{{ $trendPeakLabel }}"
                data-masked="Rp •••" data-design-text-token="label-md"
                class="font-mono text-label-md text-light-primary tabular-nums">{{ $trendPeakLabel }}</span>
        </div>

        <div class="relative h-48 flex pt-6">
            <div class="w-24 shrink-0 flex flex-col justify-between text-right pr-3 py-0.5 select-none">
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $trendAxis['top'] }}</span>
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $trendAxis['mid'] }}</span>
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">Rp 0</span>
            </div>

            <div class="relative flex-1 flex flex-col justify-between">
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                    <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                    <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                    <div class="border-b border-light-outline-variant w-full"></div>
                </div>

                <div class="relative z-10 h-full grid items-end gap-2 px-1"
                    style="grid-template-columns: repeat({{ $barCount }}, minmax(0, 1fr));">
                    @foreach ($trendBars as $bar)
                        @php
                            $compactVal = $bar['compact'] ?? $bar['formatted'];
                            $heightStyle = $bar['height'] > 0 ? "height: max(5px, {$bar['height']}%);" : 'height: 0%;';
                            $isPeak = ! empty($bar['isPeak']);
                        @endphp
                        <button type="button"
                            data-trend-bar
                            data-label="{{ $bar['label'] }}"
                            data-formatted="{{ $bar['formatted'] }}"
                            data-compact="{{ $compactVal }}"
                            title="{{ $bar['label'] }}: {{ $bar['formatted'] }}"
                            class="group h-full flex flex-col justify-end items-center focus:outline-none">
                            <span data-sensitive-amount="" data-actual-val="{{ $compactVal }}" data-masked="•••"
                                class="font-mono text-[10px] tabular-nums mb-1 truncate max-w-full {{ $isPeak ? 'text-light-primary font-semibold' : ($bar['amount'] > 0 ? 'text-light-on-surface-variant group-hover:text-light-primary' : 'text-light-outline') }}">
                                {{ $compactVal }}
                            </span>
                            <div class="animate-bar-y w-full rounded-t-sm {{ $bar['barClass'] }} transition-all duration-state-change group-hover:opacity-85"
                                style="{{ $heightStyle }} animation-delay: {{ 180 + $loop->index * 28 }}ms;">
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pl-24 grid gap-2 px-1 text-center"
            style="grid-template-columns: repeat({{ $barCount }}, minmax(0, 1fr));">
            @foreach ($trendBars as $bar)
                <span data-design-text-token="label-sm" title="{{ $bar['label'] }}: {{ $bar['formatted'] }}"
                    class="font-mono text-[11px] truncate {{ $bar['labelClass'] }}">{{ $bar['label'] }}</span>
            @endforeach
        </div>
    </div>
</article>

@push('scripts')
    <script>
        (function () {
            const readout = document.getElementById('trend-hover-readout');
            const toggleBtn = document.getElementById('btn-toggle-visibility');
            if (!readout) return;

            function updateReadout(bar) {
                const label = bar.getAttribute('data-label') || '';
                const formatted = bar.getAttribute('data-formatted') || 'Rp 0';
                const nextText = label + ': ' + formatted;
                readout.setAttribute('data-actual-val', nextText);
                const isHidden = toggleBtn && toggleBtn.getAttribute('aria-pressed') === 'true';
                readout.textContent = isHidden ? (readout.getAttribute('data-masked') || 'Rp •••') : nextText;
            }

            document.querySelectorAll('[data-trend-bar]').forEach(function (bar) {
                bar.addEventListener('mouseenter', function () { updateReadout(bar); });
                bar.addEventListener('focus', function () { updateReadout(bar); });
                bar.addEventListener('click', function () { updateReadout(bar); });
            });
        })();
    </script>
@endpush
