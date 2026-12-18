<table class="w-full text-left border-collapse">
    <thead>
        <tr class="border-b border-light-outline-variant/50">
            <th class="py-3 px-3 w-10">
                <input id="select-all-head" type="checkbox" aria-label="Pilih semua baris"
                    class="rounded border-light-outline-variant text-light-primary focus:ring-brand-pink">
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="name" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Peserta &amp; Instansi</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">NIK &amp; Kontak WA/Email</th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="training_name" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Pelatihan</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Status</th>
            <th class="py-3 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">
                <button type="button" data-sort-key="payment_amount" class="inline-flex items-center gap-1 hover:text-light-on-surface transition-colors">
                    <span>Nominal &amp; Tgl</span>
                    <span class="material-symbols-outlined text-[15px] text-light-outline" aria-hidden="true">swap_vert</span>
                </button>
            </th>
            <th class="py-3 px-3 text-right font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Aksi</th>
        </tr>
    </thead>
    <tbody id="pelatihan-table-body" class="divide-y divide-light-outline-variant/40"></tbody>
</table>
