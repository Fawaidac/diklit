<!-- Magang Search & Filter Bar (Matching Reference) -->
<div aria-label="Filter Data Magang"
    class="rounded-lg border border-light-outline-variant/50 bg-light-background/40 p-2 flex flex-wrap lg:flex-nowrap items-center gap-2">
    <div class="relative flex-1 min-w-[220px]">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
        <input id="filter-search" type="text" placeholder="Cari peserta berdasarkan Nama, Asal Instansi, Lokasi, atau Keterangan.."
            class="w-full rounded-md border border-light-outline-variant/50 bg-light-surface-container-lowest pl-10 pr-8 py-2 text-body-sm text-light-on-surface placeholder:text-light-outline focus:border-brand-pink focus:ring-brand-pink">
        <button id="btn-clear-search" type="button" hidden="" aria-label="Hapus pencarian"
            class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-5 h-5 rounded-md text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">close</span>
        </button>
    </div>

    <select id="filter-location" aria-label="Filter tujuan lokasi magang"
        class="rounded-md border border-light-outline-variant/50 bg-light-surface-container-lowest pl-3 pr-8 py-2 text-body-sm font-label text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
        <option value="">Semua Lokasi Magang</option>
        @foreach ($locations as $location)
            <option value="{{ $location }}">{{ $location }}</option>
        @endforeach
    </select>

    <select id="filter-status" aria-label="Filter status magang"
        class="rounded-md border border-light-outline-variant/50 bg-light-surface-container-lowest pl-3 pr-8 py-2 text-body-sm font-label text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
        <option value="">Semua Status</option>
        @foreach ($statuses as $status)
            <option value="{{ $status }}">{{ $status }}</option>
        @endforeach
    </select>

    <button id="btn-search-trigger" type="button"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-gradient-to-r from-[#8A2440] via-[#AC3F5B] to-[#D4637F] text-white font-label text-body-sm shadow-card hover:opacity-95 transition-opacity shrink-0">
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">search</span>
        <span>Cari</span>
    </button>
</div>
