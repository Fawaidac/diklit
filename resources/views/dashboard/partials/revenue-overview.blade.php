@php
    $monthlyTrend = $monthlyTrend ?? [
        ['month' => 'Jan', 'height' => 42, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Feb', 'height' => 48, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Mar', 'height' => 56, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Apr', 'height' => 51, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Mei', 'height' => 64, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Jun', 'height' => 60, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Jul', 'height' => 72, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Agu', 'height' => 68, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Sep', 'height' => 78, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Okt', 'height' => 74, 'barClass' => 'bg-light-surface-container-high', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Nov', 'height' => 82, 'barClass' => 'bg-brand-pink-tint border border-brand-pink', 'labelClass' => 'text-light-on-surface-variant'],
        ['month' => 'Des', 'height' => 92, 'barClass' => 'bar-hatched-pink border border-brand-pink', 'labelClass' => 'text-light-primary'],
    ];
@endphp

<!-- Left Panel: Pendapatan Diklat Stats (8 cols) -->
<article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated"
    class="animate-enter stagger-2 lg:col-span-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-lg h-full transition-shadow duration-surface-enter ease-surface-enter hover:shadow-md">
    <!-- Card Header -->
    <header class="flex flex-wrap items-center justify-between gap-gutter-md">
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
                    Rekapitulasi pemasukan pelatihan &amp; sertifikasi · Desember 2026
                </p>
            </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
            <!-- Eye Visibility Toggle -->
            <button id="btn-toggle-visibility" type="button" aria-label="Sembunyikan nominal pendapatan"
                aria-pressed="false"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md transition-colors duration-state-change ease-state-change hover:bg-brand-pink-tint">
                <span id="icon-visibility" class="material-symbols-outlined text-title-md"
                    aria-hidden="true">visibility</span>
                <span id="label-visibility" data-design-text-token="label-md">Sembunyikan</span>
            </button>

            <!-- Period Segmented Toggle -->
            <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal">
                <div role="tablist" aria-label="Periode pendapatan"
                    class="inline-flex items-center p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant gap-1">
                    <button role="tab" id="period-month" aria-selected="true" tabindex="0"
                        class="px-3 py-1.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-md transition-colors duration-state-change ease-state-change">
                        <span data-design-text-token="label-md">Bulan ini</span>
                    </button>
                    <button role="tab" id="period-year" aria-selected="false" tabindex="-1"
                        class="px-3 py-1.5 rounded-full text-light-on-surface-variant font-label text-label-md transition-colors duration-state-change ease-state-change hover:text-light-on-surface">
                        <span data-design-text-token="label-md">Tahun ini</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Rupiah Revenue Summary Banner -->
    <div
        class="rounded-lg bg-brand-pink-soft border border-brand-pink-tint p-gutter-lg flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-primary-container">
                Total Pendapatan Diklat
            </span>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span id="total-diklat-val" data-sensitive-amount="" data-month-val="Rp 1.482.500.000"
                    data-year-val="Rp 16.240.800.000" data-masked="Rp •••.•••.•••"
                    data-design-text-token="display-lg"
                    class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface tabular-nums">
                    Rp 1.482.500.000
                </span>
            </div>
        </div>
    </div>

    <!-- Monthly Revenue Trend Bars (Jan - Des) -->
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between">
            <span data-design-text-token="label-md" class="font-label text-label-md text-light-on-surface">
                Tren Pendapatan Bulanan (Rupiah)
            </span>
            <span data-sensitive-amount="" data-month-val="Des: Rp 268,5 Jt" data-year-val="Des: Rp 268,5 Jt"
                data-masked="Des: Rp •••,• Jt" data-design-text-token="label-md"
                class="font-label text-label-md text-light-primary tabular-nums">Des: Rp 268,5 Jt</span>
        </div>

        <div class="relative h-40 flex pt-gutter-sm">
            <div class="w-16 shrink-0 flex flex-col justify-between text-right pr-3 py-0.5 select-none">
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">Rp 300 Jt</span>
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">Rp 150 Jt</span>
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">Rp 0</span>
            </div>

            <div class="relative flex-1 flex flex-col justify-between">
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none">
                    <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                    <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                    <div class="border-b border-light-outline-variant w-full"></div>
                </div>

                <div class="relative z-10 h-full grid items-end gap-2 px-1"
                    style="grid-template-columns: repeat(12, minmax(0, 1fr));">
                    @foreach ($monthlyTrend as $bar)
                        <div class="animate-bar-y h-[{{ $bar['height'] }}%] rounded-t-sm {{ $bar['barClass'] }} transition-opacity duration-state-change hover:opacity-85"
                            style="animation-delay: {{ 180 + $loop->index * 28 }}ms;"></div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pl-16 flex items-center justify-between px-1">
            @foreach ($monthlyTrend as $bar)
                <span data-design-text-token="label-sm"
                    class="font-mono text-label-sm {{ $bar['labelClass'] }}">{{ $bar['month'] }}</span>
            @endforeach
        </div>
    </div>
</article>
