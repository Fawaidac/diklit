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
                Proporsi real ({{ $periodLabel }}) &middot; Pendidikan masih dummy
            </p>
        </div>

        <!-- @if (auth()->user()?->isAdmin())
            <a href="{{ route('pelatihan.data') }}" aria-label="Lihat data pendaftar pelatihan"
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary shrink-0">
                <span class="material-symbols-outlined text-title-md">arrow_forward</span>
            </a>
        @else
            <span aria-hidden="true"
                class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant shrink-0">
                <span class="material-symbols-outlined text-title-md">donut_large</span>
            </span>
        @endif -->
    </header>

    <!-- Center SVG Donut Gauge -->
    <div class="relative flex items-center justify-center py-gutter-xs">
        <svg viewBox="0 0 240 240" class="w-64 h-64 sm:w-72 sm:h-72 -rotate-90" role="img"
            aria-label="Rincian pendapatan terverifikasi: {{ $totalRevenueCompact }}">
            <!-- Track -->
            <circle cx="120" cy="120" r="96" fill="none" stroke="rgb(var(--color-surface-low))" stroke-width="22"></circle>
            @foreach ($donutSegments as $seg)
                <circle cx="120" cy="120" r="96" fill="none" stroke="{{ $seg['stroke'] }}" stroke-width="22"
                    stroke-linecap="round" stroke-dasharray="{{ $seg['dash'] }} 603.2" stroke-dashoffset="{{ $seg['offset'] }}"
                    class="animate-donut-arc"
                    style="--dash-target: {{ $seg['dash'] }}; --dash-circ: 603.2; animation-delay: {{ $seg['delay'] }}ms;">
                </circle>
            @endforeach
        </svg>

        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-12">
            <span data-sensitive-amount="" data-actual-val="{{ $totalRevenueCompact }}"
                data-masked="Rp •••" data-design-text-token="headline-md"
                class="font-display text-headline-md text-light-on-surface tabular-nums leading-none">{{ $totalRevenueCompact }}</span>
            <span data-design-text-token="body-sm"
                class="font-body text-body-sm text-light-on-surface-variant mt-1.5">total pendapatan</span>
        </div>
    </div>

    <!-- 2x2 Breakdown Grid: Magang, Penelitian, Pendidikan (Dummy), Pelatihan -->
    <div class="grid grid-cols-2 gap-gutter-sm">
        @foreach ($revenueBreakdown as $item)
            <div data-component-id="card-interactive-2" data-component-type="card" data-component-variant="interactive"
                class="rounded bg-light-surface-container-low/80 border border-transparent px-3 py-2.5 flex flex-col gap-1 transition-all duration-state-change ease-state-change hover:-translate-y-0.5 hover:border-brand-pink-tint hover:bg-brand-pink-soft/50">
                <div class="flex items-center justify-between gap-gutter-xs">
                    <div class="flex items-center gap-gutter-xs min-w-0">
                        <span class="w-2.5 h-2.5 rounded-full {{ $item['dotClass'] }} shrink-0"></span>
                        <span data-design-text-token="body-sm"
                            class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $item['label'] }}</span>
                    </div>
                    <span class="font-mono text-[11px] text-light-on-surface-variant shrink-0">{{ $item['share'] }}</span>
                </div>
                @if ($item['isDummy'])
                    <span data-design-text-token="label-lg"
                        class="font-label text-label-md text-light-on-surface-variant italic">{{ $item['value'] }}</span>
                @else
                    <span data-sensitive-amount="" data-actual-val="{{ $item['value'] }}"
                        data-masked="Rp •••" data-design-text-token="label-lg"
                        class="font-label text-label-lg text-light-on-surface tabular-nums">{{ $item['value'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
</article>
