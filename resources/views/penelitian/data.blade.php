@extends('layouts.app')

@section('title', 'Data Penelitian — Diklit RSD dr. Soebandi Jember')

@php
    $summaryCards = [
        [
            'label' => 'Total Peneliti',
            'value' => count($participants),
            'unit' => 'pendaftar',
            'icon' => 'groups',
        ],
        [
            'label' => 'Terverifikasi',
            'value' => collect($participants)->where('status', 'Terverifikasi')->count(),
            'unit' => 'lolos kaji',
            'icon' => 'verified',
        ],
        [
            'label' => 'Menunggu Verifikasi',
            'value' => collect($participants)->where('status', 'Menunggu')->count(),
            'unit' => 'perlu tinjau',
            'icon' => 'hourglass_top',
        ],
        [
            'label' => 'Selesai Penelitian',
            'value' => collect($participants)->where('status', 'Selesai')->count(),
            'unit' => 'tuntas',
            'icon' => 'workspace_premium',
        ],
    ];
@endphp

@section('page-header')
    <div class="animate-enter stagger-1 flex flex-col gap-gutter-xs">
        <div class="flex items-center gap-gutter-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-pink-soft text-light-on-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">science</span>
                Penelitian · Rekap Peneliti
            </span>
        </div>
        <h1 data-design-text-token="display-lg"
            class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
            Data Penelitian
        </h1>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
            Rekapitulasi data peneliti, profesi, judul penelitian, survei kepuasan Diklit, dan berkas unggahan.
        </p>
    </div>

    <div class="animate-enter stagger-1 flex flex-wrap items-center gap-gutter-sm">
        <a href="{{ route('penelitian.pendaftaran') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-primary-container text-white font-label text-label-md shadow-card transition-all duration-state-change hover:opacity-95 active:scale-95">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">app_registration</span>
            <span>Atur Pertanyaan</span>
        </a>
    </div>
@endsection

@section('content')
    <main class="flex flex-col gap-gutter-lg">
        @include('partials.data.stats', ['summaryCards' => $summaryCards, 'statsAriaLabel' => 'Ringkasan Data Penelitian'])
        @include('penelitian.partials.data-table')
    </main>

    @include('partials.data.detail-modal', ['modalTitle' => 'Detail Pendaftar Penelitian'])
@endsection

@push('scripts')
    <script>
        (function () {
            const ALL_PARTICIPANTS = @json($participants);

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
            const perPageSelect = document.getElementById('table-per-page');

            const tbody = document.getElementById('penelitian-table-body');
            const emptyState = document.getElementById('table-empty-state');
            const resultCountEl = document.getElementById('filter-result-count');
            const pageInfoEl = document.getElementById('pagination-info');
            const prevBtn = document.getElementById('btn-prev-page');
            const nextBtn = document.getElementById('btn-next-page');

            const modalEl = document.getElementById('participant-modal');
            const modalBody = document.getElementById('participant-modal-body');

            function escapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function getStatusBadge(status) {
                switch (status) {
                    case 'Terverifikasi': return 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300';
                    case 'Menunggu': return 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300';
                    case 'Selesai': return 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300';
                    case 'Ditolak': return 'bg-brand-pink-soft text-light-primary';
                    default: return 'bg-light-background text-light-on-surface-variant';
                }
            }

            function getStatusDot(status) {
                switch (status) {
                    case 'Terverifikasi': return 'bg-emerald-400/80';
                    case 'Menunggu': return 'bg-amber-400/80';
                    case 'Selesai': return 'bg-sky-400/80';
                    case 'Ditolak': return 'bg-brand-pink/80';
                    default: return 'bg-light-outline/50';
                }
            }

            function getSatisfactionMeta(score) {
                if (Number(score) === 3) return { label: '3 · Sangat Puas', badgeClass: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' };
                if (Number(score) === 2) return { label: '2 · Puas', badgeClass: 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300' };
                return { label: '1 · Kurang Puas', badgeClass: 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' };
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

                resultCountEl.textContent = 'Menampilkan ' + total + ' dari ' + ALL_PARTICIPANTS.length + ' pendaftar';
                emptyState.hidden = total > 0;
                tbody.innerHTML = '';

                pageRows.forEach(function (row, idx) {
                    const tr = document.createElement('tr');
                    tr.className = 'transition-colors duration-state-change hover:bg-light-background/70';

                    const profText = row.education_level ? row.profession + ' (' + row.education_level + ')' : row.profession;
                    const satMeta = getSatisfactionMeta(row.satisfaction_score);

                    const socialChip = row.social_proof_file
                        ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-background text-label-sm text-light-on-surface" title="' + escapeHtml(row.social_proof_file) + '">' +
                            '<span class="material-symbols-outlined text-[13px] text-light-primary" aria-hidden="true">thumb_up</span>' +
                            '<span>Sosmed</span></span>'
                        : '<span class="text-body-sm text-light-outline">—</span>';

                    const payChip = row.payment_proof_file
                        ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-background text-label-sm text-light-on-surface" title="' + escapeHtml(row.payment_proof_file) + '">' +
                            '<span class="material-symbols-outlined text-[13px] text-light-primary" aria-hidden="true">receipt_long</span>' +
                            '<span>Bayar</span></span>'
                        : '<span class="text-body-sm text-light-outline">—</span>';

                    tr.innerHTML =
                        '<td class="py-4 px-3"><div class="flex items-center gap-3">' +
                            '<span class="w-3 h-3 rounded-full ' + getStatusDot(row.status) + ' shrink-0"></span>' +
                            '<div class="flex flex-col"><span class="font-label text-label-md text-light-on-surface">' + escapeHtml(row.name) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">' + escapeHtml(row.phone) + ' · ' + escapeHtml(row.registered_at) + '</span></div>' +
                        '</div></td>' +
                        '<td class="py-4 px-3"><div class="flex flex-col">' +
                            '<span class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.institution_origin) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + escapeHtml(row.institution_type) + ' · ' + escapeHtml(profText) + '</span>' +
                        '</div></td>' +
                        '<td class="py-4 px-3 max-w-xs"><div class="flex flex-col gap-0.5">' +
                            '<span class="font-body text-body-sm text-light-on-surface line-clamp-2">' + escapeHtml(row.research_title) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + escapeHtml(row.research_type) + ' · ' + escapeHtml(row.data_collection) + '</span>' +
                        '</div></td>' +
                        '<td class="py-4 px-3 whitespace-nowrap"><span class="inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm ' + satMeta.badgeClass + '">' + escapeHtml(satMeta.label) + '</span></td>' +
                        '<td class="py-4 px-3 whitespace-nowrap"><div class="flex items-center gap-1.5">' + socialChip + payChip + '</div></td>' +
                        '<td class="py-4 px-3 whitespace-nowrap"><span class="inline-flex items-center px-3 py-1 rounded-full font-label text-label-sm ' + getStatusBadge(row.status) + '">' + escapeHtml(row.status) + '</span></td>' +
                        '<td class="py-4 px-3 text-right whitespace-nowrap"><button type="button" data-detail-index="' + (start + idx) + '" aria-label="Detail ' + escapeHtml(row.name) + '" class="inline-flex items-center justify-center w-8 h-8 rounded-full border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface-variant transition-colors hover:bg-brand-pink-soft hover:text-light-primary"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">more_vert</span></button></td>';

                    tbody.appendChild(tr);
                });

                const fromNum = total === 0 ? 0 : start + 1;
                const toNum = Math.min(start + perPage, total);
                pageInfoEl.textContent = fromNum + '–' + toNum + ' / ' + total;
                prevBtn.disabled = currentPage <= 1;
                nextBtn.disabled = currentPage >= totalPages;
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
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Kode &amp; Tanggal</span><p class="font-mono text-label-md text-light-on-surface mt-0.5">' + escapeHtml(row.code) + ' · ' + escapeHtml(row.registered_at) + '</p></div>' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Status Verifikasi</span><div class="mt-1"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm ' + getStatusBadge(row.status) + '">' + escapeHtml(row.status) + '</span></div></div>' +
                    '</div>' +
                    '<div class="flex flex-col gap-2.5 rounded-lg bg-light-background/70 p-gutter-md max-h-[55vh] overflow-y-auto">' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">1. Nama Lengkap</span><p class="font-title text-title-md text-light-on-surface">' + escapeHtml(row.name) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">2. Nomor HP</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + escapeHtml(row.phone) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">3. Asal Institusi Peneliti</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.institution_origin) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">4. Institusi Peneliti</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.institution_type) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">5. Jenis Penelitian</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.research_type) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">6. Kelompok Profesi</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.profession) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">7. Jenis Pendidikan (Jika Mahasiswa)</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.education_level || '-') + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">8. Judul Penelitian</span><p class="font-label text-label-md text-light-primary">' + escapeHtml(row.research_title) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">9. Pengambilan Data</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.data_collection) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">10. Kepuasan Pelayanan Bidang Diklit</span><p class="mt-0.5"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm ' + satMeta.badgeClass + '">' + escapeHtml(satMeta.label) + '</span></p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">11. Bukti Follow Media Sosial RSD dr. Soebandi Jember</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.social_proof_file || 'Belum diunggah') + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">12. Bukti Pembayaran</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.payment_proof_file || 'Belum diunggah') + '</p></div>' +
                    '</div>';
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
            clearSearchBtn.addEventListener('click', function () { searchInput.value = ''; applyFilters(); searchInput.focus(); });
            instTypeSelect.addEventListener('change', applyFilters);
            resTypeSelect.addEventListener('change', applyFilters);
            dataColSelect.addEventListener('change', applyFilters);
            statusSelect.addEventListener('change', applyFilters);
            resetBtn.addEventListener('click', resetAllFilters);
            const emptyResetBtn = document.getElementById('btn-empty-reset');
            if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetAllFilters);

            perPageSelect.addEventListener('change', function () { perPage = parseInt(perPageSelect.value, 10) || 8; currentPage = 1; renderTable(); });
            prevBtn.addEventListener('click', function () { if (currentPage > 1) { currentPage--; renderTable(); } });
            nextBtn.addEventListener('click', function () { const totalPages = Math.max(1, Math.ceil(filtered.length / perPage)); if (currentPage < totalPages) { currentPage++; renderTable(); } });

            tbody.addEventListener('click', function (e) {
                const btn = e.target.closest('button[data-detail-index]');
                if (!btn) return;
                const row = filtered[parseInt(btn.dataset.detailIndex, 10)];
                if (row) openParticipantModal(row);
            });

            document.getElementById('btn-close-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            document.getElementById('btn-ok-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            modalEl.addEventListener('click', function (e) { if (e.target === modalEl) modalEl.hidden = true; });

            document.getElementById('btn-export-csv').addEventListener('click', function () {
                const headers = ['Kode', 'Nama Lengkap', 'Nomor HP', 'Asal Institusi Peneliti', 'Institusi Peneliti', 'Jenis Penelitian', 'Kelompok Profesi', 'Jenis Pendidikan', 'Judul Penelitian', 'Pengambilan Data', 'Kepuasan Diklit', 'Bukti Follow Sosmed', 'Bukti Pembayaran', 'Tanggal Daftar', 'Status'];
                const lines = [headers.join(',')].concat(filtered.map(function (r) {
                    return [r.code, r.name, r.phone, r.institution_origin, r.institution_type, r.research_type, r.profession, r.education_level || '-', r.research_title, r.data_collection, r.satisfaction_score, r.social_proof_file || '-', r.payment_proof_file || '-', r.registered_at, r.status]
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
