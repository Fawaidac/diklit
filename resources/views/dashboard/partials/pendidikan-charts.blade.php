@php
    $institusiStats = $pendidikanStats['institusiStats'];
    $ksmStats = $pendidikanStats['ksmStats'];
    $totalMahasiswaAktif = $pendidikanStats['totalMahasiswaAktif'];
    $totalKsmPenempatan = $pendidikanStats['totalKsmPenempatan'];
    $instScaleMax = max(1, $pendidikanStats['instScaleMax']);
    $ksmScaleMax = max(1, $pendidikanStats['ksmScaleMax']);
    $instPeak = $pendidikanStats['instPeakCount'];
    $ksmPeak = $pendidikanStats['ksmPeakCount'];
    $isLive = $pendidikanStats['isLive'];
@endphp

<!-- Pendidikan Visual Analytics (Full-Width Stacked Cards) -->
<section id="pendidikan-charts" aria-label="Statistik Pendidikan Klinik" class="flex flex-col gap-gutter-lg">
    <div class="animate-enter stagger-4 flex flex-wrap items-center justify-between gap-gutter-sm px-1 pt-1">
        <div class="flex items-center gap-gutter-sm">
            <span class="w-9 h-9 rounded-full bg-brand-pink-soft text-light-primary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
            </span>
            <div class="flex flex-col">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                        Statistik Pendidikan
                    </h2>
                    @if ($isLive)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 font-label text-label-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Live · soedik
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-pink-soft border border-brand-pink-tint font-label text-label-sm text-light-on-primary-container">
                            Fallback Offline
                        </span>
                    @endif
                </div>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                    Rincian grafik Pendidikan Klinik: sebaran Mahasiswa Aktif per Institusi dan distribusi penempatan KSM / STASE / LAB.
                </p>
            </div>
        </div>
    </div>

    <!-- Card 1 (Full Width): Mahasiswa Aktif per Institusi -->
    <article data-edu-chart="institusi"
        class="animate-enter stagger-5 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md transition-shadow duration-surface-enter ease-surface-enter hover:shadow-card-hover">
        <header class="flex flex-wrap items-start justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-md">
                <div class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col">
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                        Mahasiswa Aktif
                    </h3>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                        {{ count($institusiStats) }} Institusi &middot; Total {{ number_format($totalMahasiswaAktif, 0, ',', '.') }} mahasiswa
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-pink-soft/70 border border-brand-pink-tint">
                    <span class="w-2.5 h-2.5 rounded-sm bg-brand-pink inline-block"></span>
                    <span class="font-label text-label-sm text-light-on-primary-container">Institusi</span>
                </div>
                <span data-edu-readout="institusi"
                    class="px-3 py-1.5 rounded-md bg-brand-pink-soft/50 font-mono text-label-sm text-light-primary tabular-nums">
                    Tertinggi: {{ $pendidikanStats['instPeakReadout'] }}
                </span>
                <button type="button" data-edu-sort="institusi" data-sort-mode="default"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-light-surface-container-low border border-light-outline-variant/70 font-label text-label-sm text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">sort</span>
                    <span data-sort-label>Urut Terbanyak</span>
                </button>
            </div>
        </header>

        <!-- Full-Width Bar Chart Area -->
        <div class="overflow-x-auto pb-1">
            <div class="min-w-[820px] flex flex-col">
                <div class="relative h-56 flex pt-6">
                    <div class="w-16 shrink-0 flex flex-col justify-between text-right pr-3 py-0.5 select-none">
                        @foreach ($pendidikanStats['instTicks'] as $tick)
                            <span class="font-mono text-[11px] text-light-on-surface-variant tabular-nums leading-none">
                                {{ number_format($tick, 0, ',', '.') }}
                            </span>
                        @endforeach
                    </div>

                    <div class="relative flex-1 flex flex-col justify-between">
                        <div class="inset-0 absolute flex flex-col justify-between pointer-events-none">
                            @for ($line = 0; $line < count($pendidikanStats['instTicks']) - 1; $line++)
                                <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                            @endfor
                            <div class="border-b border-light-outline-variant w-full"></div>
                        </div>

                        <div data-edu-bars="institusi" class="relative z-10 h-full grid items-end gap-2 px-2"
                            style="grid-template-columns: repeat({{ max(1, count($institusiStats)) }}, minmax(0, 1fr));">
                            @foreach ($institusiStats as $item)
                                @php
                                    $pct = round(($item['count'] / $instScaleMax) * 100, 2);
                                    $heightStyle = $item['count'] > 0 ? "height: max(6px, {$pct}%);" : 'height: 0%;';
                                    $isPeak = $instPeak > 0 && $item['count'] === $instPeak;
                                @endphp
                                <button type="button"
                                    data-edu-bar
                                    data-order="{{ $loop->index }}"
                                    data-count="{{ $item['count'] }}"
                                    data-full="{{ $item['full'] }}"
                                    data-short="{{ $item['label'] }}"
                                    title="{{ $item['full'] }}: {{ number_format($item['count'], 0, ',', '.') }}"
                                    class="group h-full flex flex-col justify-end items-center focus:outline-none">
                                    <span class="font-mono text-[11px] tabular-nums mb-1 {{ $isPeak ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant group-hover:text-light-primary' }}">
                                        {{ number_format($item['count'], 0, ',', '.') }}
                                    </span>
                                    <div class="animate-bar-y w-full max-w-[44px] rounded-t-sm transition-all duration-state-change group-hover:opacity-85 {{ $isPeak ? 'bar-hatched-pink border border-brand-pink' : 'bg-brand-pink-tint border border-brand-pink' }}"
                                        style="{{ $heightStyle }} animation-delay: {{ 160 + $loop->index * 24 }}ms;">
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Clean Horizontal Labels (Full-width prevents wrapping collision) -->
                <div data-edu-labels="institusi" class="pl-16 grid gap-2 px-2 pt-3 items-start"
                    style="grid-template-columns: repeat({{ max(1, count($institusiStats)) }}, minmax(0, 1fr));">
                    @foreach ($institusiStats as $item)
                        <div data-edu-label-item data-order="{{ $loop->index }}" data-count="{{ $item['count'] }}"
                            class="text-center px-0.5">
                            <span title="{{ $item['full'] }}"
                                class="block font-mono text-[11px] leading-snug break-words {{ $instPeak > 0 && $item['count'] === $instPeak ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">
                                {{ $item['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </article>

    <!-- Card 2 (Full Width): KSM / STASE / LAB -->
    <article data-edu-chart="ksm"
        class="animate-enter stagger-6 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md transition-shadow duration-surface-enter ease-surface-enter hover:shadow-card-hover">
        <header class="flex flex-wrap items-start justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-md">
                <div class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">medical_services</span>
                </div>
                <div class="flex flex-col">
                    <h3 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                        KSM / STASE / LAB
                    </h3>
                    <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                        {{ count($ksmStats) }} Bagian / Stase &middot; {{ number_format($totalKsmPenempatan, 0, ',', '.') }} penempatan
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-pink-soft/70 border border-brand-pink-tint">
                    <span class="w-2.5 h-2.5 rounded-sm bg-brand-pink inline-block"></span>
                    <span class="font-label text-label-sm text-light-on-primary-container">KSM / STASE / LAB</span>
                </div>
                <span data-edu-readout="ksm"
                    class="px-3 py-1.5 rounded-md bg-brand-pink-soft/50 font-mono text-label-sm text-light-primary tabular-nums">
                    Tertinggi: {{ $pendidikanStats['ksmPeakReadout'] }}
                </span>
                <button type="button" data-edu-sort="ksm" data-sort-mode="default"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-light-surface-container-low border border-light-outline-variant/70 font-label text-label-sm text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">sort</span>
                    <span data-sort-label>Urut Terbanyak</span>
                </button>
            </div>
        </header>

        <!-- Full-Width Bar Chart Area -->
        <div class="overflow-x-auto pb-2">
            <div class="min-w-[980px] flex flex-col">
                <div class="relative h-56 flex pt-6">
                    <div class="w-16 shrink-0 flex flex-col justify-between text-right pr-3 py-0.5 select-none">
                        @foreach ($pendidikanStats['ksmTicks'] as $tick)
                            <span class="font-mono text-[11px] text-light-on-surface-variant tabular-nums leading-none">
                                {{ number_format($tick, 0, ',', '.') }}
                            </span>
                        @endforeach
                    </div>

                    <div class="relative flex-1 flex flex-col justify-between">
                        <div class="inset-0 absolute flex flex-col justify-between pointer-events-none">
                            @for ($line = 0; $line < count($pendidikanStats['ksmTicks']) - 1; $line++)
                                <div class="border-b border-dashed border-light-outline-variant/60 w-full"></div>
                            @endfor
                            <div class="border-b border-light-outline-variant w-full"></div>
                        </div>

                        <div data-edu-bars="ksm" class="relative z-10 h-full grid items-end gap-1.5 px-2"
                            style="grid-template-columns: repeat({{ max(1, count($ksmStats)) }}, minmax(0, 1fr));">
                            @foreach ($ksmStats as $item)
                                @php
                                    $pct = round(($item['count'] / $ksmScaleMax) * 100, 2);
                                    $heightStyle = $item['count'] > 0 ? "height: max(6px, {$pct}%);" : 'height: 0%;';
                                    $isPeak = $ksmPeak > 0 && $item['count'] === $ksmPeak;
                                @endphp
                                <button type="button"
                                    data-edu-bar
                                    data-order="{{ $loop->index }}"
                                    data-count="{{ $item['count'] }}"
                                    data-full="{{ $item['full'] }}"
                                    data-short="{{ $item['label'] }}"
                                    title="{{ $item['full'] }}: {{ number_format($item['count'], 0, ',', '.') }}"
                                    class="group h-full flex flex-col justify-end items-center focus:outline-none">
                                    <span class="font-mono text-[10px] tabular-nums mb-1 {{ $isPeak ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant group-hover:text-light-primary' }}">
                                        {{ number_format($item['count'], 0, ',', '.') }}
                                    </span>
                                    <div class="animate-bar-y w-full max-w-[30px] rounded-t-sm transition-all duration-state-change group-hover:opacity-85 {{ $isPeak ? 'bar-hatched-pink border border-brand-pink' : 'bg-brand-pink/75 border border-brand-pink' }}"
                                        style="{{ $heightStyle }} animation-delay: {{ 180 + $loop->index * 16 }}ms;">
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Geometrically Parallel Rotated Labels (Anchored from column center) -->
                <div data-edu-labels="ksm" class="pl-16 grid gap-1.5 px-2 pt-2 h-32 items-start"
                    style="grid-template-columns: repeat({{ max(1, count($ksmStats)) }}, minmax(0, 1fr));">
                    @foreach ($ksmStats as $item)
                        <div data-edu-label-item data-order="{{ $loop->index }}" data-count="{{ $item['count'] }}"
                            class="relative h-full">
                            <span title="{{ $item['full'] }}"
                                class="absolute top-1 left-1/2 -translate-x-full origin-top-right -rotate-45 font-mono text-[11px] whitespace-nowrap {{ $ksmPeak > 0 && $item['count'] === $ksmPeak ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">
                                {{ $item['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </article>
</section>

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('[data-edu-chart]').forEach(function (card) {
                const key = card.getAttribute('data-edu-chart');
                const barsWrap = card.querySelector('[data-edu-bars="' + key + '"]');
                const labelsWrap = card.querySelector('[data-edu-labels="' + key + '"]');
                const readout = card.querySelector('[data-edu-readout="' + key + '"]');
                const sortBtn = card.querySelector('[data-edu-sort="' + key + '"]');

                if (!barsWrap || !labelsWrap) return;

                function updateReadout(bar) {
                    if (!readout || !bar) return;
                    const full = bar.getAttribute('data-full') || '';
                    const count = Number(bar.getAttribute('data-count') || 0).toLocaleString('id-ID');
                    readout.textContent = full + ': ' + count;
                }

                barsWrap.querySelectorAll('[data-edu-bar]').forEach(function (bar) {
                    bar.addEventListener('mouseenter', function () { updateReadout(bar); });
                    bar.addEventListener('focus', function () { updateReadout(bar); });
                    bar.addEventListener('click', function () { updateReadout(bar); });
                });

                if (sortBtn) {
                    const sortLabel = sortBtn.querySelector('[data-sort-label]');
                    sortBtn.addEventListener('click', function () {
                        const mode = sortBtn.getAttribute('data-sort-mode') === 'desc' ? 'default' : 'desc';
                        sortBtn.setAttribute('data-sort-mode', mode);
                        if (sortLabel) sortLabel.textContent = mode === 'desc' ? 'Urut A–Z' : 'Urut Terbanyak';

                        const bars = Array.from(barsWrap.children);
                        const labels = Array.from(labelsWrap.children);

                        const sorter = function (a, b) {
                            if (mode === 'desc') {
                                return Number(b.getAttribute('data-count')) - Number(a.getAttribute('data-count'));
                            }
                            return Number(a.getAttribute('data-order')) - Number(b.getAttribute('data-order'));
                        };

                        bars.sort(sorter).forEach(function (el) { barsWrap.appendChild(el); });
                        labels.sort(sorter).forEach(function (el) { labelsWrap.appendChild(el); });
                    });
                }
            });
        })();
    </script>
@endpush
