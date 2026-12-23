<!-- Toast Feedback -->
<div id="data-toast" hidden=""
    class="fixed bottom-6 right-6 z-50 flex items-center gap-gutter-sm px-4 py-3 rounded-lg bg-light-inverse-surface text-light-inverse-on-surface shadow-lg font-label text-label-md">
    <span class="material-symbols-outlined text-title-md text-dark-tertiary" aria-hidden="true">check_circle</span>
    <span id="data-toast-text">Kode berhasil disalin.</span>
</div>

<!-- Unified White Workspace Card (Matching Reference Layout) -->
<section aria-label="{{ $cardTitle }}"
    class="animate-enter stagger-1 rounded-xl bg-light-surface-container-lowest p-5 sm:p-7 shadow-card flex flex-col gap-5">

    <!-- Card Top Header -->
    <header class="flex flex-wrap items-start sm:items-center justify-between gap-4">
        <div class="flex items-start sm:items-center gap-3.5">
            <div class="w-11 h-11 rounded-lg bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $cardIcon }}</span>
            </div>
            <div class="flex flex-col gap-0.5">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="font-display text-title-lg sm:text-[22px] font-semibold text-light-on-surface leading-tight">
                        {{ $cardTitle }}
                    </h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-sm bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 font-label text-label-sm">
                        {{ $cardBadge }}
                    </span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    {{ $cardSubtitle }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button id="btn-export-csv" type="button"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-light-outline-variant/70 bg-light-surface-container-lowest text-light-on-surface font-label text-body-sm transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
                <span>Export CSV</span>
            </button>

            <a href="{{ $publicUrl }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-light-outline-variant/70 bg-light-surface-container-lowest text-light-on-surface font-label text-body-sm transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                <span>Form Publik</span>
            </a>

            <a href="{{ $builderUrl }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-light-primary-container text-white font-label text-body-sm shadow-card transition-all duration-state-change hover:opacity-95 active:scale-95">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">app_registration</span>
                <span>Atur Pertanyaan</span>
            </a>
        </div>
    </header>

    <!-- Optional Sub-Module Tabs -->
    @hasSection('data-tabs')
        @yield('data-tabs')
    @endif

    <!-- 4-Column Divided KPI Bar -->
    <div aria-label="{{ $statsAriaLabel ?? 'Ringkasan Data' }}"
        class="rounded-lg border border-light-outline-variant/50 bg-light-background/40 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-light-outline-variant/50">
        @foreach ($summaryCards as $stat)
            <div class="px-4 sm:px-5 py-3.5 flex flex-col gap-1">
                <span class="font-label text-[11px] font-semibold tracking-wider uppercase text-light-on-surface-variant">
                    {{ $stat['label'] }}
                </span>
                @if (!empty($stat['isTimestamp']))
                    <div class="flex items-center gap-2 pt-0.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20 shrink-0"></span>
                        <span class="font-label text-label-lg font-semibold text-light-on-surface tabular-nums">{{ $stat['value'] }}</span>
                    </div>
                @else
                    <div class="flex items-baseline gap-2">
                        <span class="font-display text-headline-md font-semibold text-light-on-surface tabular-nums leading-tight">{{ $stat['value'] }}</span>
                        <span class="font-label text-label-sm text-emerald-600 dark:text-emerald-400">{{ $stat['unit'] }}</span>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Search & Filter Bar -->
    @yield('data-filters')

    <!-- Sub-header Strip -->
    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
        <div class="flex flex-wrap items-center gap-2">
            <span class="font-body text-body-sm text-light-on-surface-variant">
                {{ $listLabel }} &middot; <span id="filter-result-count" class="text-light-on-surface font-medium">Menampilkan {{ $totalCount }} dari {{ $totalCount }} data</span>
            </span>
            <span id="selected-count-badge" hidden=""
                class="inline-flex items-center px-2 py-0.5 rounded-sm bg-brand-pink-soft text-light-primary font-label text-label-sm">
                0 dipilih
            </span>
        </div>

        <div class="flex items-center gap-2">
            <button id="btn-reset-filters" type="button" title="Reset filter"
                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface-variant font-label text-body-sm transition-colors hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">filter_alt_off</span>
                <span>Reset</span>
            </button>

            <button id="btn-select-all-rows" type="button" aria-pressed="false"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface font-label text-body-sm transition-colors hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">check</span>
                <span>Pilih semua baris</span>
            </button>
        </div>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto">
        @yield('data-table')
    </div>

    <!-- Empty State -->
    <div id="table-empty-state" hidden="" class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-light-outline" aria-hidden="true">search_off</span>
        <p class="font-title text-title-md text-light-on-surface">Data tidak ditemukan</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
        <button id="btn-empty-reset" type="button"
            class="mt-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-brand-pink-soft text-light-on-primary-container font-label text-label-md hover:bg-brand-pink-tint">
            <span>Reset Semua Filter</span>
        </button>
    </div>

    <!-- Pagination Footer -->
    <footer class="flex flex-wrap items-center justify-between gap-gutter-md pt-4 border-t border-light-outline-variant/40">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 font-body text-body-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">view_list</span>
                <span>Tampilkan</span>
            </span>
            <div role="group" aria-label="Jumlah baris per halaman"
                class="inline-flex items-center p-1 rounded-lg bg-light-surface-container-low border border-light-outline-variant/60 gap-0.5">
                @foreach ([5, 8, 12] as $rowSize)
                    <button type="button" data-per-page-btn="{{ $rowSize }}"
                        aria-pressed="{{ $rowSize === 8 ? 'true' : 'false' }}"
                        class="min-w-[34px] h-7 px-2.5 rounded-md font-mono text-label-sm transition-all duration-state-change {{ $rowSize === 8 ? 'bg-light-primary-container text-white shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container-lowest' }}">
                        {{ $rowSize }}
                    </button>
                @endforeach
            </div>
            <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline">baris</span>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <span id="pagination-info" class="font-body text-body-sm text-light-on-surface-variant tabular-nums"></span>
            <nav aria-label="Navigasi halaman tabel"
                class="inline-flex items-center p-1 rounded-lg bg-light-surface-container-low border border-light-outline-variant/60 gap-1">
                <button id="btn-prev-page" type="button" aria-label="Halaman sebelumnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-md text-light-on-surface hover:bg-light-surface-container-lowest hover:text-light-primary transition-colors disabled:opacity-35 disabled:pointer-events-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                </button>
                <div id="pagination-pages" class="inline-flex items-center gap-1"></div>
                <button id="btn-next-page" type="button" aria-label="Halaman berikutnya"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-md text-light-on-surface hover:bg-light-surface-container-lowest hover:text-light-primary transition-colors disabled:opacity-35 disabled:pointer-events-none">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                </button>
            </nav>
        </div>
    </footer>
</section>
