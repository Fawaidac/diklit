<!-- Minimalist Unified Table Card -->
<section aria-label="Tabel Data Magang"
    class="animate-enter stagger-3 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md">
    @include('magang.partials.data-filters')

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-light-outline-variant/50">
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                        <button type="button" data-sort-key="name"
                            class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                            <span>Nama Peserta</span>
                            <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                        </button>
                    </th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                        <button type="button" data-sort-key="institution_origin"
                            class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                            <span>Asal Instansi / Mandiri</span>
                            <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                        </button>
                    </th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Tujuan Lokasi</th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Tanggal &amp; Lama Magang</th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                        <button type="button" data-sort-key="fee"
                            class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                            <span>Biaya</span>
                            <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                        </button>
                    </th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Keterangan</th>
                    <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Status</th>
                    <th class="py-3 px-3 w-12" aria-label="Aksi"></th>
                </tr>
            </thead>
            <tbody id="magang-table-body" class="divide-y divide-light-outline-variant/40"></tbody>
        </table>
    </div>

    <!-- Empty State -->
    <div id="table-empty-state" hidden="" class="p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-light-outline" aria-hidden="true">search_off</span>
        <p class="font-title text-title-md text-light-on-surface">Data tidak ditemukan</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Coba ubah kata kunci pencarian atau reset filter yang aktif.</p>
        <button id="btn-empty-reset" type="button"
            class="mt-1 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-brand-pink-soft text-light-on-primary-container font-label text-label-md hover:bg-brand-pink-tint">
            <span>Reset Semua Filter</span>
        </button>
    </div>

    <!-- Minimalist Footer -->
    <footer class="flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-sm border-t border-light-outline-variant/40">
        <div class="flex items-center gap-gutter-md">
            <span id="filter-result-count" class="font-body text-body-sm text-light-on-surface-variant">
                Menampilkan {{ count($participants) }} dari {{ count($participants) }} peserta
            </span>

            <div class="flex items-center gap-1.5">
                <label for="table-per-page" class="font-body text-body-sm text-light-on-surface-variant">Baris:</label>
                <select id="table-per-page"
                    class="rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest px-3 py-1 text-body-sm text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                    <option value="5">5</option>
                    <option value="8" selected>8</option>
                    <option value="12">12</option>
                </select>
            </div>
        </div>

        <div class="flex items-center gap-gutter-sm">
            <span id="pagination-info" class="font-body text-body-sm text-light-on-surface-variant tabular-nums mr-1"></span>
            <button id="btn-prev-page" type="button" aria-label="Halaman sebelumnya"
                class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </button>
            <button id="btn-next-page" type="button" aria-label="Halaman berikutnya"
                class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
        </div>
    </footer>
</section>
