@php
    $revenueBreakdown = $revenueBreakdown ?? [
        [
            'label' => 'Magang',
            'dotClass' => 'bg-light-primary',
            'monthVal' => 'Rp 272,0 Jt',
            'yearVal' => 'Rp 2,98 M',
            'masked' => 'Rp ••• Jt',
        ],
        [
            'label' => 'Penelitian',
            'dotClass' => 'bg-light-outline',
            'monthVal' => 'Rp 198,0 Jt',
            'yearVal' => 'Rp 2,16 M',
            'masked' => 'Rp ••• Jt',
        ],
        [
            'label' => 'Pendidikan',
            'dotClass' => 'bg-brand-pink-tint border border-brand-pink',
            'monthVal' => 'Rp 370,0 Jt',
            'yearVal' => 'Rp 4,06 M',
            'masked' => 'Rp ••• Jt',
        ],
        [
            'label' => 'Pelatihan',
            'dotClass' => 'bg-brand-pink',
            'monthVal' => 'Rp 642,5 Jt',
            'yearVal' => 'Rp 7,04 M',
            'masked' => 'Rp ••• Jt',
        ],
    ];
@endphp

<!-- Right Panel: Rincian Pendapatan Donut Chart (4 cols) -->
<article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated"
    class="animate-enter stagger-3 lg:col-span-4 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col justify-between gap-gutter-lg h-full transition-shadow duration-surface-enter ease-surface-enter hover:shadow-card-hover">
    <!-- Card Header -->
    <header class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-pink"></span>
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                    Rincian Pendapatan
                </h2>
            </div>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                4 kategori · nominal dalam Rupiah
            </p>
        </div>

        <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
            type="button" aria-label="Lihat detail rincian pendapatan"
            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary shrink-0">
            <span class="material-symbols-outlined text-title-md">arrow_forward</span>
        </button>
    </header>

    <!-- Center SVG Donut Gauge -->
    <div class="relative flex items-center justify-center py-gutter-xs">
        <svg viewBox="0 0 240 240" class="w-64 h-64 sm:w-72 sm:h-72 -rotate-90" role="img"
            aria-label="Rincian pendapatan: Pelatihan 43%, Pendidikan 25%, Magang 18%, Penelitian 13%">
            <!-- Track -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="rgb(var(--color-surface-low))" stroke-width="22"></circle>
            <!-- Pelatihan: 642.5 / 1482.5 = 43.3% -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="#F37F94" stroke-width="22"
                stroke-linecap="round" stroke-dasharray="254 603.2" stroke-dashoffset="0"
                class="animate-donut-arc" style="--dash-target: 254; --dash-circ: 603.2; animation-delay: 220ms;"></circle>
            <!-- Pendidikan: 370.0 / 1482.5 = 25.0% -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="#FFB2BD" stroke-width="22"
                stroke-linecap="round" stroke-dasharray="144 603.2" stroke-dashoffset="-261"
                class="animate-donut-arc" style="--dash-target: 144; --dash-circ: 603.2; animation-delay: 300ms;"></circle>
            <!-- Magang: 272.0 / 1482.5 = 18.3% -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="#9F3D52" stroke-width="22"
                stroke-linecap="round" stroke-dasharray="104 603.2" stroke-dashoffset="-412"
                class="animate-donut-arc" style="--dash-target: 104; --dash-circ: 603.2; animation-delay: 380ms;"></circle>
            <!-- Penelitian: 198.0 / 1482.5 = 13.4% -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="rgb(var(--color-outline))" stroke-width="22"
                stroke-linecap="round" stroke-dasharray="74 603.2" stroke-dashoffset="-523"
                class="animate-donut-arc" style="--dash-target: 74; --dash-circ: 603.2; animation-delay: 460ms;"></circle>
        </svg>

        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-12">
            <span data-sensitive-amount="" data-month-val="Rp 1,48 M" data-year-val="Rp 16,24 M"
                data-masked="Rp •••" data-design-text-token="headline-md"
                class="font-display text-headline-md text-light-on-surface tabular-nums leading-none">Rp 1,48 M</span>
            <span data-design-text-token="body-sm"
                class="font-body text-body-sm text-light-on-surface-variant mt-1.5">total pendapatan</span>
        </div>
    </div>

    <!-- 2x2 Breakdown Grid: Magang, Penelitian, Pendidikan, Pelatihan -->
    <div class="grid grid-cols-2 gap-gutter-sm">
        @foreach ($revenueBreakdown as $item)
            <div data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive"
                class="rounded bg-light-surface-container-low/80 border border-transparent px-3 py-2.5 flex flex-col gap-1 transition-all duration-state-change ease-state-change hover:-translate-y-0.5 hover:border-brand-pink-tint hover:bg-brand-pink-soft/50">
                <div class="flex items-center gap-gutter-xs">
                    <span class="w-2.5 h-2.5 rounded-full {{ $item['dotClass'] }} shrink-0"></span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">{{ $item['label'] }}</span>
                </div>
                <span data-sensitive-amount="" data-month-val="{{ $item['monthVal'] }}"
                    data-year-val="{{ $item['yearVal'] }}" data-masked="{{ $item['masked'] }}"
                    data-design-text-token="label-lg"
                    class="font-label text-label-lg text-light-on-surface tabular-nums">{{ $item['monthVal'] }}</span>
            </div>
        @endforeach
    </div>
</article>
