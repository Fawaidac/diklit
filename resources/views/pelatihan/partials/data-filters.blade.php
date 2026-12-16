<!-- Pelatihan Table Top Toolbar -->
<div aria-label="Filter Data Pelatihan" class="flex flex-wrap items-center justify-between gap-gutter-sm pb-gutter-xs">
    <div class="flex flex-wrap items-center gap-2">
        <select id="filter-training" aria-label="Filter nama pelatihan"
            class="rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest pl-3.5 pr-8 py-2 text-body-sm font-label text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            <option value="">Semua Pelatihan</option>
            @foreach ($trainings as $training)
                <option value="{{ $training }}">{{ $training }}</option>
            @endforeach
        </select>

        <select id="filter-status" aria-label="Filter status pendaftaran"
            class="rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest pl-3.5 pr-8 py-2 text-body-sm font-label text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            <option value="">Semua Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}">{{ $status }}</option>
            @endforeach
        </select>

        <button id="btn-reset-filters" type="button" title="Reset filter"
            class="inline-flex items-center gap-1 px-3 py-2 rounded-full text-light-on-surface-variant font-label text-body-sm transition-colors hover:bg-brand-pink-soft hover:text-light-primary">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">filter_alt_off</span>
            <span>Reset</span>
        </button>
    </div>

    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
        <div class="relative flex-1 sm:w-64">
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
            <input id="filter-search" type="text" placeholder="Cari nama, NIK, instansi, email..."
                class="w-full rounded-full border border-light-outline-variant/60 bg-light-background/70 pl-10 pr-8 py-2 text-body-sm text-light-on-surface placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
            <button id="btn-clear-search" type="button" hidden="" aria-label="Hapus pencarian"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-5 h-5 rounded-full text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">close</span>
            </button>
        </div>

        <button id="btn-export-csv" type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-light-outline-variant/70 bg-light-surface-container-lowest text-light-on-surface font-label text-body-sm transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-primary shrink-0">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">download</span>
            <span>CSV</span>
        </button>
    </div>
</div>
