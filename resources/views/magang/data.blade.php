@extends('layouts.app')

@section('title', 'Data ' . ($isMitra ? 'Magang Mitra' : 'Magang Mandiri') . ' — Diklit RSD dr. Soebandi Jember')

@php
    $totalOrang = collect($participants)->sum(fn (array $p): int => (int) ($p['participant_count'] ?? 1));
    $totalFee = collect($participants)->sum('fee');
    $activeOrang = collect($participants)
        ->filter(fn (array $p): bool => in_array($p['status'], ['Terverifikasi', 'Sedang dalam Proses'], true))
        ->sum(fn (array $p): int => (int) ($p['participant_count'] ?? 1));

    $summaryCards = $isMitra
        ? [
            [
                'label' => 'TOTAL PENGAJUAN MITRA',
                'value' => number_format(count($participants), 0, ',', '.'),
                'unit' => $totalOrang . ' Peserta',
            ],
            [
                'label' => 'PESERTA AKTIF',
                'value' => number_format($activeOrang, 0, ',', '.'),
                'unit' => 'Terverifikasi & Proses',
            ],
            [
                'label' => 'INSTITUSI MITRA',
                'value' => number_format(count($institutions), 0, ',', '.'),
                'unit' => 'Instansi',
            ],
            [
                'label' => 'MASUK TERBARU',
                'value' => $participants[0]['start_date'] ?? now()->translatedFormat('d M Y'),
                'isTimestamp' => true,
            ],
        ]
        : [
            [
                'label' => 'PENGAJUAN MANDIRI',
                'value' => number_format(count($participants), 0, ',', '.'),
                'unit' => $totalOrang . ' Peserta',
            ],
            [
                'label' => 'PESERTA AKTIF',
                'value' => number_format($activeOrang, 0, ',', '.'),
                'unit' => 'Terverifikasi & Proses',
            ],
            [
                'label' => 'TOTAL NOMINAL',
                'value' => 'Rp ' . number_format($totalFee / 1000000, 2, ',', '.') . ' Jt',
                'unit' => 'Tercatat',
            ],
            [
                'label' => 'MASUK TERBARU',
                'value' => $participants[0]['start_date'] ?? now()->translatedFormat('d M Y'),
                'isTimestamp' => true,
            ],
        ];
@endphp

@section('data-tabs')
    <div aria-label="Pilih Data Magang" class="flex flex-wrap items-center gap-2">
        <div class="inline-flex items-center p-1 rounded-lg bg-light-surface-container-low border border-light-outline-variant/60 gap-1">
            <a href="{{ route('magang.data', ['tab' => 'mandiri']) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md font-label text-label-md transition-colors {{ ! $isMitra ? 'bg-light-primary-container text-white shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                <span>Magang Mandiri</span>
                <span class="px-1.5 py-0.5 rounded text-[11px] font-mono {{ ! $isMitra ? 'bg-white/20 text-white' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">{{ $mandiriCount }}</span>
            </a>
            <a href="{{ route('magang.data', ['tab' => 'mitra']) }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-md font-label text-label-md transition-colors {{ $isMitra ? 'bg-light-primary-container text-white shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">handshake</span>
                <span>Magang Mitra</span>
                <span class="px-1.5 py-0.5 rounded text-[11px] font-mono {{ $isMitra ? 'bg-white/20 text-white' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">{{ $mitraCount }}</span>
            </a>
        </div>
    </div>
@endsection

@section('data-filters')
    @include('magang.partials.data-filters')
@endsection

@section('data-table')
    @include('magang.partials.data-table')
@endsection

@section('content')
    @include('partials.data.shell', [
        'cardTitle' => $isMitra ? 'Data Magang Mitra' : 'Data Magang Mandiri',
        'cardIcon' => $isMitra ? 'handshake' : 'person_add',
        'cardBadge' => $isMitra ? 'Institusi Kerja Sama' : 'Mandiri Berbayar',
        'cardSubtitle' => $isMitra
            ? 'Rekapitulasi peserta magang institusi mitra: jumlah peserta, tanggal masuk/keluar, jenis kelamin, tanggal lahir, kontak, dan lampiran berkas.'
            : 'Rekapitulasi pendaftar magang mandiri: jumlah peserta, tanggal masuk/keluar, alamat, profesi, area magang, persyaratan, dan bukti pembayaran.',
        'publicUrl' => $isMitra ? route('public.magang_mitra.form') : route('public.magang_mandiri.form'),
        'builderUrl' => route('magang.pendaftaran', ['tab' => $activeTab]),
        'statsAriaLabel' => 'Ringkasan Data Magang',
        'summaryCards' => $summaryCards,
        'listLabel' => $isMitra ? 'Daftar Magang Mitra' : 'Daftar Magang Mandiri',
        'totalCount' => count($participants),
    ])

    @include('partials.data.detail-modal', [
        'modalTitle' => $isMitra ? 'Detail Peserta Magang Mitra' : 'Detail Peserta Magang Mandiri',
        'statuses' => $statuses,
    ])
@endsection

@push('scripts')
    @include('partials.data.table-script')
    <script>
        (function () {
            const IS_MITRA = @json($isMitra);
            const ALL_PARTICIPANTS = @json($participants);
            const UI = window.DiklitDataTable;

            let filtered = ALL_PARTICIPANTS.slice();
            let currentPage = 1;
            let perPage = 8;
            let sortKey = null;
            let sortAsc = true;

            const searchInput = document.getElementById('filter-search');
            const clearSearchBtn = document.getElementById('btn-clear-search');
            const secondarySelect = document.getElementById('filter-secondary');
            const statusSelect = document.getElementById('filter-status');
            const resetBtn = document.getElementById('btn-reset-filters');
            const searchTriggerBtn = document.getElementById('btn-search-trigger');
            const perPageSelect = document.getElementById('table-per-page');

            const tbody = document.getElementById('magang-table-body');
            const emptyState = document.getElementById('table-empty-state');
            const resultCountEl = document.getElementById('filter-result-count');
            const pageInfoEl = document.getElementById('pagination-info');
            const prevBtn = document.getElementById('btn-prev-page');
            const nextBtn = document.getElementById('btn-next-page');

            const modalEl = document.getElementById('participant-modal');
            const modalBody = document.getElementById('participant-modal-body');
            const syncSelection = UI.bindSelection(tbody);
            const statusUpdater = UI.bindStatusUpdater({
                updateUrlTemplate: @json(route('registrations.status.update', ['module' => 'magang', 'id' => '__ID__'])),
                onUpdated: function () {
                    if (statusSelect.value) {
                        applyFilters();
                    } else {
                        renderTable();
                    }
                },
            });

            function countUploadedAttachments(row) {
                const keys = IS_MITRA
                    ? ['photo_file', 'institution_letter_file', 'ktp_file', 'str_file', 'ijazah_file']
                    : ['photo_file', 'institution_letter_file', 'ktp_file', 'str_file', 'ijazah_file', 'payment_proof_file'];
                return keys.filter(function (k) { return Boolean(row[k]); }).length;
            }

            function applyFilters() {
                const q = searchInput.value.trim().toLowerCase();
                const secondary = secondarySelect.value;
                const status = statusSelect.value;

                clearSearchBtn.hidden = q.length === 0;

                filtered = ALL_PARTICIPANTS.filter(function (row) {
                    const matchQuery = !q ||
                        row.code.toLowerCase().includes(q) ||
                        row.name.toLowerCase().includes(q) ||
                        (row.email || '').toLowerCase().includes(q) ||
                        (row.phone || '').toLowerCase().includes(q) ||
                        (row.institution_origin || '').toLowerCase().includes(q) ||
                        (row.profession || '').toLowerCase().includes(q) ||
                        (row.address || '').toLowerCase().includes(q) ||
                        (row.target_location || '').toLowerCase().includes(q);
                    const matchSecondary = !secondary || (IS_MITRA
                        ? row.institution_origin === secondary
                        : row.target_location === secondary);
                    return matchQuery && matchSecondary && (!status || row.status === status);
                });

                if (sortKey) {
                    filtered.sort(function (a, b) {
                        if (sortKey === 'fee') {
                            return sortAsc ? a.fee - b.fee : b.fee - a.fee;
                        }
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
                    tr.className = 'transition-colors duration-state-change hover:bg-brand-pink-soft/45';
                    const docCount = countUploadedAttachments(row);
                    const totalDocs = IS_MITRA ? 5 : 6;

                    const col1Sub = IS_MITRA
                        ? (row.institution_origin || '-')
                        : ((row.profession || '-') + ' · ' + row.code);

                    const col2Html = IS_MITRA
                        ? '<div class="flex flex-col">' +
                            '<span class="font-body text-body-sm text-light-on-surface">' + UI.escapeHtml(row.gender || '-') + ' · Lahir: ' + UI.escapeHtml(row.birth_date || '-') + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + UI.escapeHtml(row.phone || '-') + ' · ' + UI.escapeHtml(row.email || '-') + '</span>' +
                          '</div>'
                        : '<div class="flex flex-col max-w-[230px]">' +
                            '<span class="font-body text-body-sm text-light-on-surface truncate">' + UI.escapeHtml(row.phone || '-') + ' · ' + UI.escapeHtml(row.email || '-') + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant truncate">' + UI.escapeHtml(row.address || '-') + '</span>' +
                          '</div>';

                    const col3Html = IS_MITRA
                        ? '<div class="flex flex-col">' +
                            '<span class="font-mono text-body-sm text-light-on-surface tabular-nums">' + UI.escapeHtml(row.start_date) + ' &ndash; ' + UI.escapeHtml(row.end_date) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + UI.escapeHtml(String(row.participant_count || 1)) + ' peserta · ' + UI.escapeHtml(row.code) + '</span>' +
                          '</div>'
                        : '<div class="flex flex-col">' +
                            '<span class="font-label text-body-sm text-light-primary">' + UI.escapeHtml(row.target_location || '-') + ' (' + UI.escapeHtml(String(row.participant_count || 1)) + ' org)</span>' +
                            '<span class="font-mono text-body-sm text-light-on-surface-variant tabular-nums">' + UI.escapeHtml(row.start_date) + ' &ndash; ' + UI.escapeHtml(row.end_date) + '</span>' +
                          '</div>';

                    const col5Html = IS_MITRA
                        ? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest font-mono text-body-sm text-light-on-surface">' +
                            '<span class="material-symbols-outlined text-[15px] text-light-primary" aria-hidden="true">attach_file</span>' +
                            '<span>' + docCount + '/' + totalDocs + ' berkas</span>' +
                          '</span>'
                        : '<div class="flex flex-col">' +
                            '<span class="font-label text-label-sm text-light-on-surface tabular-nums">' + UI.formatRupiah(row.fee) + '</span>' +
                            '<span class="font-mono text-body-sm text-light-on-surface-variant">' + docCount + '/' + totalDocs + ' berkas</span>' +
                          '</div>';

                    tr.innerHTML =
                        '<td class="py-3.5 px-3">' +
                            '<input type="checkbox" data-row-check="" aria-label="Pilih ' + UI.escapeHtml(row.name) + '" class="rounded border-light-outline-variant text-light-primary focus:ring-brand-pink">' +
                        '</td>' +
                        '<td class="py-3.5 px-3">' +
                            '<div class="flex items-center gap-3">' +
                                '<div class="w-9 h-9 rounded-lg bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">' +
                                    '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">' + (IS_MITRA ? 'handshake' : 'person_add') + '</span>' +
                                '</div>' +
                                '<div class="flex flex-col">' +
                                    '<span class="font-label text-label-md text-light-on-surface">' + UI.escapeHtml(row.name) + '</span>' +
                                    '<span class="font-body text-body-sm text-light-on-surface-variant">' + UI.escapeHtml(col1Sub) + '</span>' +
                                '</div>' +
                            '</div>' +
                        '</td>' +
                        '<td class="py-3.5 px-3">' + col2Html + '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' + col3Html + '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' +
                            '<span class="inline-flex items-center px-2.5 py-1 rounded-md font-label text-label-sm ' + UI.statusBadge(row.status) + '">' +
                                UI.escapeHtml(row.status) +
                            '</span>' +
                        '</td>' +
                        '<td class="py-3.5 px-3 whitespace-nowrap">' + col5Html + '</td>' +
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
                secondarySelect.value = '';
                statusSelect.value = '';
                sortKey = null;
                sortAsc = true;
                applyFilters();
            }

            function renderSharedDocuments(row, startNumber, heading) {
                return '<div class="pt-1 border-t border-light-outline-variant/40 flex flex-col gap-2">' +
                    '<span class="font-label text-label-md text-light-on-surface">' + startNumber + '. ' + heading + '</span>' +
                    '<div><span class="text-body-sm text-light-on-surface-variant">1) Foto</span>' + UI.renderFilePreview(row.photo_file, row.photo_url, 'Foto') + '</div>' +
                    '<div><span class="text-body-sm text-light-on-surface-variant">2) Surat Institusi</span>' + UI.renderFilePreview(row.institution_letter_file, row.institution_letter_url, 'Surat Institusi') + '</div>' +
                    '<div><span class="text-body-sm text-light-on-surface-variant">3) KTP</span>' + UI.renderFilePreview(row.ktp_file, row.ktp_url, 'KTP') + '</div>' +
                    '<div><span class="text-body-sm text-light-on-surface-variant">4) STR</span>' + UI.renderFilePreview(row.str_file, row.str_url, 'STR') + '</div>' +
                    '<div><span class="text-body-sm text-light-on-surface-variant">5) Ijazah</span>' + UI.renderFilePreview(row.ijazah_file, row.ijazah_url, 'Ijazah') + '</div>' +
                '</div>';
            }

            function openParticipantModal(row) {
                const detailFields = IS_MITRA
                    ? '<div><span class="text-body-sm text-light-on-surface-variant">1. Nama</span><p class="font-title text-title-md text-light-on-surface">' + UI.escapeHtml(row.name) + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">2. Jumlah Peserta</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(String(row.participant_count || 1)) + ' orang</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">3. Tanggal Masuk – Tanggal Keluar</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.start_date) + ' – ' + UI.escapeHtml(row.end_date) + ' (' + UI.escapeHtml(row.duration) + ')</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">4. Institusi</span><p class="font-label text-label-md text-light-primary">' + UI.escapeHtml(row.institution_origin) + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">5. Jenis Kelamin</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.gender || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">6. Tanggal Lahir</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.birth_date || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">7. Nomor HP</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.phone || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">8. Email</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.email || '-') + '</p></div>' +
                      renderSharedDocuments(row, 9, 'Lampiran Berkas') +
                      UI.renderStatusNote(row.status_note)
                    : '<div><span class="text-body-sm text-light-on-surface-variant">1. Nama</span><p class="font-title text-title-md text-light-on-surface">' + UI.escapeHtml(row.name) + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">2. Jumlah Peserta</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(String(row.participant_count || 1)) + ' orang</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">3. Tanggal Masuk – Tanggal Keluar</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.start_date) + ' – ' + UI.escapeHtml(row.end_date) + ' (' + UI.escapeHtml(row.duration) + ')</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">4. Alamat</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.address || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">5. Jenis Profesi</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.profession || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">6. Nomor HP</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + UI.escapeHtml(row.phone || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">7. Email</span><p class="font-body text-body-md text-light-on-surface">' + UI.escapeHtml(row.email || '-') + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">8. Area Magang</span><p class="font-label text-label-md text-light-primary">' + UI.escapeHtml(row.target_location || '-') + '</p></div>' +
                      renderSharedDocuments(row, 9, 'Persyaratan Berkas') +
                      '<div class="pt-1 border-t border-light-outline-variant/40"><span class="text-body-sm text-light-on-surface-variant">10. Nominal Pembayaran</span><p class="font-label text-label-lg text-light-on-surface tabular-nums">' + UI.formatRupiah(row.fee) + '</p></div>' +
                      '<div><span class="text-body-sm text-light-on-surface-variant">11. Bukti Pembayaran</span>' + UI.renderFilePreview(row.payment_proof_file, row.payment_proof_url, 'Bukti Pembayaran') + '</div>' +
                      UI.renderStatusNote(row.status_note);

                modalBody.innerHTML =
                    '<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Kode Pendaftaran</span><p class="font-mono text-label-md text-light-on-surface mt-0.5">' + UI.escapeHtml(row.code) + '</p></div>' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Status Magang</span><div class="mt-1"><span id="modal-row-status-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-md font-label text-label-sm ' + UI.statusBadge(row.status) + '">' + UI.escapeHtml(row.status) + '</span></div></div>' +
                    '</div>' +
                    '<div class="flex flex-col gap-2.5 rounded-lg bg-light-background/70 p-gutter-md">' + detailFields + '</div>';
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
            secondarySelect.addEventListener('change', applyFilters);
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
                    UI.copyText(copyBtn.dataset.copyCode, 'Kode Magang');
                }
            });

            document.getElementById('btn-close-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            document.getElementById('btn-ok-participant-modal').addEventListener('click', function () { modalEl.hidden = true; });
            modalEl.addEventListener('click', function (e) { if (e.target === modalEl) modalEl.hidden = true; });

            document.getElementById('btn-export-csv').addEventListener('click', function () {
                const headers = IS_MITRA
                    ? ['Kode', 'Nama', 'Jumlah Peserta', 'Tanggal Masuk', 'Tanggal Keluar', 'Institusi', 'Jenis Kelamin', 'Tanggal Lahir', 'Nomor HP', 'Email', 'Foto', 'Surat Institusi', 'KTP', 'STR', 'Ijazah', 'Status']
                    : ['Kode', 'Nama', 'Jumlah Peserta', 'Tanggal Masuk', 'Tanggal Keluar', 'Alamat', 'Jenis Profesi', 'Nomor HP', 'Email', 'Area Magang', 'Foto', 'Surat Institusi', 'KTP', 'STR', 'Ijazah', 'Nominal Pembayaran', 'Bukti Pembayaran', 'Status'];

                const lines = [headers.join(',')].concat(filtered.map(function (r) {
                    const cols = IS_MITRA
                        ? [r.code, r.name, r.participant_count, r.start_date, r.end_date, r.institution_origin, r.gender || '-', r.birth_date || '-', r.phone || '-', r.email || '-', r.photo_file || '-', r.institution_letter_file || '-', r.ktp_file || '-', r.str_file || '-', r.ijazah_file || '-', r.status]
                        : [r.code, r.name, r.participant_count, r.start_date, r.end_date, r.address || '-', r.profession || '-', r.phone || '-', r.email || '-', r.target_location || '-', r.photo_file || '-', r.institution_letter_file || '-', r.ktp_file || '-', r.str_file || '-', r.ijazah_file || '-', r.fee, r.payment_proof_file || '-', r.status];

                    return cols.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(',');
                }));

                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = IS_MITRA ? 'data-magang-mitra-diklit.csv' : 'data-magang-mandiri-diklit.csv';
                a.click();
                URL.revokeObjectURL(url);
            });

            renderTable();
        })();
    </script>
@endpush
