<table class="w-full text-left border-collapse">
    <thead>
        <tr class="border-b border-light-outline-variant/50">
            <th class="py-3 px-3 w-10">
                <input id="select-all-head" type="checkbox" aria-label="Pilih semua baris"
                    class="rounded border-light-outline-variant text-light-primary focus:ring-brand-pink">
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="name" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Nama &amp; Asal Instansi</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Kode &amp; Jadwal Magang</th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="target_location" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Tujuan Lokasi</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Status</th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="fee" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Biaya &amp; Lama</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 text-right font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Aksi</th>
        </tr>
    </thead>
    <tbody id="magang-table-body" class="divide-y divide-light-outline-variant/40"></tbody>
</table>
