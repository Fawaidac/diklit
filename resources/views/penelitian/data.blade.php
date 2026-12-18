@extends('layouts.app')

@section('title', 'Data Penelitian — Diklit RSD dr. Soebandi Jember')

@php
    $summaryCards = [
        [
            'label' => 'TOTAL PENELITI',
            'value' => number_format(count($participants), 0, ',', '.'),
            'unit' => 'Terdaftar',
        ],
        [
            'label' => 'TERVERIFIKASI',
            'value' => number_format(collect($participants)->where('status', 'Terverifikasi')->count(), 0, ',', '.'),
            'unit' => 'Lolos Kaji',
        ],
        [
            'label' => 'SELESAI RISET',
            'value' => number_format(collect($participants)->where('status', 'Selesai')->count(), 0, ',', '.'),
            'unit' => 'Tuntas',
        ],
        [
            'label' => 'PEMBARUAN TERAKHIR',
            'value' => $participants[0]['registered_at'] ?? now()->translatedFormat('d M Y'),
            'isTimestamp' => true,
        ],
    ];
@endphp

@section('data-filters')
    @include('penelitian.partials.data-filters')
@endsection

@section('data-table')
    @include('penelitian.partials.data-table')
@endsection

@section('content')
    @include('partials.data.shell', [
        'cardTitle' => 'Data Penelitian',
        'cardIcon' => 'science',
        'cardBadge' => 'Kaji Etik & Riset',
        'cardSubtitle' => 'Rekapitulasi peneliti, asal institusi, kelompok profesi, judul penelitian, kepuasan pelayanan Diklit, dan berkas unggahan.',
        'publicUrl' => route('public.penelitian.form'),
        'builderUrl' => route('penelitian.pendaftaran'),
        'statsAriaLabel' => 'Ringkasan Data Penelitian',
        'summaryCards' => $summaryCards,
        'listLabel' => 'Daftar Penelitian',
        'totalCount' => count($participants),
    ])

    @include('partials.data.detail-modal', [
        'modalTitle' => 'Detail Pendaftar Penelitian',
        'statuses' => $statuses,
    ])
@endsection

@push('scripts')
    @include('partials.data.table-script')
    <script>
        (function () {
            const ALL_PARTICIPANTS = @json($participants);
            const UI = window.DiklitDataTable;

            let filtered = ALL_PARTICIPANTS.slice();
            let currentPage = 1;
            let perPage = 8;
            let sortKey = null;
            let sortAsc = true;

            const searchInput = document.getElementById('filter-search');
            const clearSearchBtn = document.getElementById('btn-clear-search');
            const instTypeSelect = document.getElementById('filter-institution-type');
            const resTypeSelect = document.getElementById('filter-research-type');
            const dataColSelect = document.getElementById('filter-data-collection');
            const statusSelect = document.getElementById('filter-status');
            const resetBtn = document.getElementById('btn-reset-filters');
            const searchTriggerBtn = document.getElementById('btn-search-trigger');
            const perPageSelect = document.getElementById('table-per-page');

            const tbody = document.getElementById('penelitian-table-body');
            const emptyState = document.getElementById('table-empty-state');
            const resultCountEl = document.getElementById('filter-result-count');
            const pageInfoEl = document.getElementById('pagination-info');
            const prevBtn = document.getElementById('btn-prev-page');
            const nextBtn = document.getElementById('btn-next-page');

            const modalEl = document.getElementById('participant-modal');
            const modalBody = document.getElementById('participant-modal-body');
            const syncSelection = UI.bindSelection(tbody);
            const statusUpdater = UI.bindStatusUpdater({
                updateUrlTemplate: @json(route('registrations.status.update', ['module' => 'penelitian', 'id' => '__ID__'])),
                onUpdated: function () {
                    if (statusSelect.value) {
                        applyFilters();
                    } else {
                        renderTable();
                    }
                },
            });

            function getSatisfactionMeta(score) {
                if (Number(score) === 3) return { label: '3 · Sangat Puas', badgeClass: 'text-emerald-600 dark:text-emerald-400' };
                if (Number(score) === 2) return { label: '2 · Puas', badgeClass: 'text-sky-600 dark:text-sky-400' };
                return { label: '1 · Kurang Puas', badgeClass: 'text-amber-600 dark:text-amber-400' };
            }

            function applyFilters() {
                const q = searchInput.value.trim().toLowerCase();
                const instType = instTypeSelect.value;
                const resType = resTypeSelect.value;
                const dataCol = dataColSelect.value;
                const status = statusSelect.value;

                clearSearchBtn.hidden = q.length === 0;

                filtered = ALL_PARTICIPANTS.filter(function (row) {
                    const matchQuery = !q ||
                        row.code.toLowerCase().includes(q) ||
                        row.name.toLowerCase().includes(q) ||
                        (row.email || '').toLowerCase().includes(q) ||
                        row.phone.toLowerCase().includes(q) ||
                        row.institution_origin.toLowerCase().includes(q) ||
                        row.profession.toLowerCase().includes(q) ||
                        row.research_title.toLowerCase().includes(q);
                    return matchQuery &&
                        (!instType || row.institution_type === instType) &&
                        (!resType || row.research_type === resType) &&
                        (!dataCol || row.data_collection === dataCol) &&
                        (!status || row.status === status);
                });

                if (sortKey) {
                    filtered.sort(function (a, b) {
                        const va = String(a[sortKey] || '').toLowerCase();
                        const vb = String(b[sortKey] || '').toLowerCase();
                        if (va < vb) return sortAsc ? -1 : 1;
                        if (va > vb) return sortAsc ? 1 : -1;
                        return 0;
                    });
                }

                currentPage = 1;
                renderTable();
            }

            function renderTable() {
                const total = filtered.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage > totalPages) currentPage = totalPages;

                const start = (currentPage - 1) * perPage;
                const pageRows = filtered.slice(start, start + perPage);

                resultCountEl.textContent = 'Menampilkan ' + total + ' dari ' + ALL_PARTICIPANTS.length + ' peneliti';
                emptyState.hidden = total > 0;
                tbody.innerHTML = '';

                pageRows.forEach(function (row, idx) {
                    const tr = document.createElement('tr');
                    tr.className = 'transition-colors duration-state-change hover:bg-brand-pink-soft/45';

                    const profText = row.education_level ? row.profession + ' (' + row.education_level + ')' : row.profession;
                    const satMeta = getSatisfactionMeta(row.satisfaction_score);

                    tr.innerHTML =
                        '<td class="py-3.5 px-3">' +
                            '<input type="checkbox" data-row-check="" aria-label="Pilih ' + UI.escapeHtml(row.name) + '" class="rounded border-light-outline-variant text-light-primary focus:ring-brand-pink">' +
                        '</td>' +
                        '<td class="py-3.5 px-3">' +
                            '<div class="flex items-center gap-3">' +
                                '<div class="w-9 h-9 rounded-lg bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">' +
                                    '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">science</span>' +
                                '</div>' +
                                '<div class="flex flex-col">' +
                                    '<span class="font-label text-label-md text-light-on-surface">' + UI.escapeHtml(row.name) + '</span>' +
                                    '<span class="font-body text-body-sm text-light-on-surface-variant">' + UI.escapeHtml(row.institution_origin) + ' &middot; ' + UI.escapeHtml(profText) + '</span>' +
                                '</div>' +
                            '</div>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 max-w-xs">' +
                            '<div class="flex flex-col">' +
                                '<span class="font-mono text-label-sm text-light-primary">' + UI.escapeHtml(row.code) + ' &middot; ' + UI.escapeHtml(row.research_type) + '</span>' +
                                '<span class="font-body text-body-sm text-light-on-surface-variant line-clamp-1">' + UI.escapeHtml(row.research_title) + '</span>' +
                            '</div>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' +
                            '<span class="inline-flex items-center px-2.5 py-1 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest font-label text-body-sm text-light-on-surface">' +
                                UI.escapeHtml(row.data_collection) +
                            '</span>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' +
                            '<span class="inline-flex items-center px-2.5 py-1 rounded-md font-label text-label-sm ' + UI.statusBadge(row.status) + '">' +
                                UI.escapeHtml(row.status) +
                            '</span>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' +
                            '<div class="flex flex-col">' +
                                '<span class="font-label text-label-sm ' + satMeta.badgeClass + '">' + UI.escapeHtml(satMeta.label) + '</span>' +
                                '<span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">' + UI.escapeHtml(row.registered_at) + '</span>' +
                            '</div>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 text-right whitespace-nowrap">' +
                            '<div class="inline-flex items-center gap-1.5">' +
                                '<button type="button" data-detail-index="' + (start + idx) + '" class="px-3 py-1.5 rounded-md border border-light-outline-variant/70 bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors">Detail</button>' +
                                '<button type="button" data-copy-code="' + UI.escapeHtml(row.code) + '" class="px-3 py-1.5 rounded-md border border-light-outline-variant/70 bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors">Salin ID</button>' +
                            '</div>' +
                        '</td>';

                    tbody.appendChild(tr);
                });

                const fromNum = total === 0 ? 0 : start + 1;
                const toNum = Math.min(start + perPage, total);
                pageInfoEl.textContent = fromNum + '–' + toNum + ' / ' + total;
                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= totalPages;
                syncSelection();
            }

            function resetAllFilters() {
                searchInput.value = '';
                instTypeSelect.value = '';
                resTypeSelect.value = '';
                dataColSelect.value = '';
                statusSelect.value = '';
                sortKey = null;
                sortAsc = true;
                applyFilters();
            }

            function openParticipantModal(row) {
                const satMeta = getSatisfactionMeta(row.satisfaction_score);
                modalBody.innerHTML =
                    '<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Kode &amp; Tanggal</span><p class="font-mono text-label-md text-light-on-surface mt-0.5">' + UI.escapeHtml(row.code) + ' · ' + UI.escapeHtml(row.registered_at) + '</p></div>' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Status Verifikasi</span><div class="mt-1"><span id="modal-row-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-md font-label text-label-sm ' + UI.statusBadge(row.status) + '">' + UI.escapeHtml(row.status) + '</span></div></div>' +
                    '</div>' +
                    '<div class="flex flex-col gap-2.5 rounded-lg bg-light-background/70 p-gutter-md max-h-[55vh] overflow-y-auto">' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">1. Nama Lengkap</span><p class="font-title text-title-md text-light-on-surface">' + UI.escapeHtml(row.name) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">2. Email</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.email || '-') + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">3. Nomor HP</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.phone) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">4. Asal Institusi Peneliti</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.institution_origin) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">5. Institusi Peneliti</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.institution_type) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">6. Jenis Penelitian</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.research_type) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">7. Kelompok Profesi</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.profession) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">8. Jenis Pendidikan (Jika Mahasiswa)</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.education_level || '-') + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">9. Judul Penelitian</span><p class="font-label text-label-md text-light-primary">' + UI.escapeHtml(row.research_title) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">10. Pengambilan Data</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.data_collection) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">11. Kepuasan Pelayanan Bidang Diklit</span><p class="font-label text-label-md ' + satMeta.badgeClass + '">' + UI.escapeHtml(satMeta.label) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">12. Bukti Follow Media Sosial RSD dr. Soebandi Jember</span>' + UI.renderFilePreview(row.social_proof_file, row.social_proof_url, 'Bukti Follow Sosmed') + '</div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">13. Bukti Pembayaran</span>' + UI.renderFilePreview(row.payment_proof_file, row.payment_proof_url, 'Bukti Pembayaran') + '</div>' +
                        UI.renderStatusNote(row.status_note) +
                    '</div>';
                statusUpdater.setRow(row);
                modalEl.hidden = false;
            }

            document.querySelectorAll('button[data-sort-key]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const key = btn.dataset.sortKey;
                    sortAsc = sortKey === key ? !sortAsc : true;
                    sortKey = key;
                    applyFilters();
                });
            });

            searchInput.addEventListener('input', applyFilters);
            searchTriggerBtn?.addEventListener('click', applyFilters);
            clearSearchBtn.addEventListener('click', function () { searchInput.value = ''; applyFilters(); searchInput.focus(); });
            instTypeSelect.addEventListener('change', applyFilters);
            resTypeSelect.addEventListener('change', applyFilters);
            dataColSelect.addEventListener('change', applyFilters);
            statusSelect.addEventListener('change', applyFilters);
            resetBtn.addEventListener('click', resetAllFilters);
            document.getElementById('btn-empty-reset')?.addEventListener('click', resetAllFilters);

            perPageSelect.addEventListener('change', function () { perPage = parseInt(perPageSelect.value, 10) || 8; currentPage = 1; renderTable(); });
            prevBtn.addEventListener('click', function () { if (currentPage > 1) { currentPage--; renderTable(); } });
            nextBtn.addEventListener('click', function () { const totalPages = Math.max(1, Math.ceil(filtered.length / perPage)); if (currentPage < totalPages) { currentPage++; renderTable(); } });

            tbody.addEventListener('click', function (e) {
                const detailBtn = e.target.closest('button[data-detail-index]');
                if (detailBtn) {
                    const row = filtered[parseInt(detailBtn.dataset.detailIndex, 10)];
                    if (row) openParticipantModal(row);
                    return;
                }
                const copyBtn = e.target.closest('button[data-copy-code]');
                if (copyBtn) {
                    UI.copyText(copyBtn.dataset.copyCode, 'Kode Penelitian');
                }
            });

            document.getElementById('btn-close-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            document.getElementById('btn-ok-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            modalEl.addEventListener('click', function (e) { if (e.target === modalEl) modalEl.hidden = true; });

            document.getElementById('btn-export-csv').addEventListener('click', function () {
                const headers = ['Kode', 'Nama Lengkap', 'Email', 'Nomor HP', 'Asal Institusi Peneliti', 'Institusi Peneliti', 'Jenis Penelitian', 'Kelompok Profesi', 'Jenis Pendidikan', 'Judul Penelitian', 'Pengambilan Data', 'Kepuasan Diklit', 'Bukti Follow Sosmed', 'Bukti Pembayaran', 'Tanggal Daftar', 'Status'];
                const lines = [headers.join(',')].concat(filtered.map(function (r) {
                    return [r.code, r.name, r.email || '-', r.phone, r.institution_origin, r.institution_type, r.research_type, r.profession, r.education_level || '-', r.research_title, r.data_collection, r.satisfaction_score, r.social_proof_file || '-', r.payment_proof_file || '-', r.registered_at, r.status]
                        .map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(',');
                }));
                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'data-penelitian-diklit.csv';
                a.click();
                URL.revokeObjectURL(url);
            });

            renderTable();
        })();
    </script>
@endpush
