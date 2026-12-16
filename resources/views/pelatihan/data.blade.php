@extends('layouts.app')

@section('title', 'Data Pelatihan — Diklit RSD dr. Soebandi Jember')

@php
    $totalNominal = collect($participants)->sum('payment_amount');
    $summaryCards = [
        [
            'label' => 'Total Peserta',
            'value' => count($participants),
            'unit' => 'pendaftar',
            'icon' => 'groups',
        ],
        [
            'label' => 'Terverifikasi',
            'value' => collect($participants)->where('status', 'Terverifikasi')->count(),
            'unit' => 'siap kelas',
            'icon' => 'verified',
        ],
        [
            'label' => 'Menunggu Verifikasi',
            'value' => collect($participants)->where('status', 'Menunggu')->count(),
            'unit' => 'perlu tinjau',
            'icon' => 'hourglass_top',
        ],
        [
            'label' => 'Total Nominal',
            'value' => 'Rp ' . number_format($totalNominal / 1000000, 1, ',', '.') . ' Jt',
            'unit' => 'tercatat',
            'icon' => 'payments',
        ],
    ];
@endphp

@section('page-header')
    <div class="animate-enter stagger-1 flex flex-col gap-gutter-xs">
        <div class="flex items-center gap-gutter-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-pink-soft text-light-on-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">model_training</span>
                Pelatihan · Rekap Peserta
            </span>
        </div>
        <h1 data-design-text-token="display-lg"
            class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
            Data Pelatihan
        </h1>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
            Rekapitulasi peserta pelatihan, NIK, instansi, kontak WhatsApp &amp; email, serta bukti dan nominal pembayaran.
        </p>
    </div>

    <div class="animate-enter stagger-1 flex flex-wrap items-center gap-gutter-sm">
        <a href="{{ route('pelatihan.pendaftaran') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-light-primary-container text-white font-label text-label-md shadow-card transition-all duration-state-change hover:opacity-95 active:scale-95">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">app_registration</span>
            <span>Atur Pertanyaan</span>
        </a>
    </div>
@endsection

@section('content')
    <main class="flex flex-col gap-gutter-lg">
        @include('partials.data.stats', ['summaryCards' => $summaryCards, 'statsAriaLabel' => 'Ringkasan Data Pelatihan'])
        @include('pelatihan.partials.data-table')
    </main>

    @include('partials.data.detail-modal', ['modalTitle' => 'Detail Peserta Pelatihan'])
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
            const trainingSelect = document.getElementById('filter-training');
            const statusSelect = document.getElementById('filter-status');
            const resetBtn = document.getElementById('btn-reset-filters');
            const perPageSelect = document.getElementById('table-per-page');

            const tbody = document.getElementById('pelatihan-table-body');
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

            function formatRupiah(amount) {
                return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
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

            function applyFilters() {
                const q = searchInput.value.trim().toLowerCase();
                const training = trainingSelect.value;
                const status = statusSelect.value;

                clearSearchBtn.hidden = q.length === 0;

                filtered = ALL_PARTICIPANTS.filter(function (row) {
                    const matchQuery = !q ||
                        row.code.toLowerCase().includes(q) ||
                        row.name.toLowerCase().includes(q) ||
                        row.nik.toLowerCase().includes(q) ||
                        row.institution.toLowerCase().includes(q) ||
                        row.phone.toLowerCase().includes(q) ||
                        row.email.toLowerCase().includes(q) ||
                        row.training_name.toLowerCase().includes(q);
                    return matchQuery &&
                        (!training || row.training_name === training) &&
                        (!status || row.status === status);
                });

                if (sortKey) {
                    filtered.sort(function (a, b) {
                        if (sortKey === 'payment_amount') {
                            return sortAsc ? a.payment_amount - b.payment_amount : b.payment_amount - a.payment_amount;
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

                resultCountEl.textContent = 'Menampilkan ' + total + ' dari ' + ALL_PARTICIPANTS.length + ' peserta';
                emptyState.hidden = total > 0;
                tbody.innerHTML = '';

                pageRows.forEach(function (row, idx) {
                    const tr = document.createElement('tr');
                    tr.className = 'transition-colors duration-state-change hover:bg-light-background/70';

                    const proofChip = row.payment_proof_file
                        ? '<span class="inline-flex items-center gap-1 text-body-sm text-light-on-surface-variant" title="' + escapeHtml(row.payment_proof_file) + '">' +
                            '<span class="material-symbols-outlined text-[14px] text-light-primary" aria-hidden="true">receipt_long</span>' +
                            '<span>' + escapeHtml(row.payment_proof_file) + '</span></span>'
                        : '<span class="text-body-sm text-light-outline">Belum upload</span>';

                    tr.innerHTML =
                        '<td class="py-4 px-3"><div class="flex items-center gap-3">' +
                            '<span class="w-3 h-3 rounded-full ' + getStatusDot(row.status) + ' shrink-0"></span>' +
                            '<div class="flex flex-col"><span class="font-label text-label-md text-light-on-surface">' + escapeHtml(row.name) + '</span>' +
                            '<span class="font-mono text-body-sm text-light-on-surface-variant tabular-nums">NIK: ' + escapeHtml(row.nik) + '</span></div>' +
                        '</div></td>' +
                        '<td class="py-4 px-3 max-w-xs"><div class="flex flex-col">' +
                            '<span class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.training_name) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + escapeHtml(row.registered_at) + '</span>' +
                        '</div></td>' +
                        '<td class="py-4 px-3 max-w-xs"><div class="flex flex-col">' +
                            '<span class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.institution) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant line-clamp-1">' + escapeHtml(row.address) + '</span>' +
                        '</div></td>' +
                        '<td class="py-4 px-3"><div class="flex flex-col">' +
                            '<span class="font-body text-body-sm text-light-on-surface tabular-nums">' + escapeHtml(row.phone) + '</span>' +
                            '<span class="font-body text-body-sm text-light-on-surface-variant">' + escapeHtml(row.email) + '</span>' +
                        '</div></td>' +
                        '<td class="py-4 px-3 whitespace-nowrap"><div class="flex flex-col gap-0.5">' +
                            '<span class="font-label text-label-md text-light-on-surface tabular-nums">' + formatRupiah(row.payment_amount) + '</span>' +
                            proofChip +
                        '</div></td>' +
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
                trainingSelect.value = '';
                statusSelect.value = '';
                sortKey = null;
                sortAsc = true;
                applyFilters();
            }

            function openParticipantModal(row) {
                modalBody.innerHTML =
                    '<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Kode &amp; Tanggal</span><p class="font-mono text-label-md text-light-on-surface mt-0.5">' + escapeHtml(row.code) + ' · ' + escapeHtml(row.registered_at) + '</p></div>' +
                        '<div class="rounded-lg bg-light-background p-3"><span class="text-body-sm text-light-on-surface-variant">Status Verifikasi</span><div class="mt-1"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm ' + getStatusBadge(row.status) + '">' + escapeHtml(row.status) + '</span></div></div>' +
                    '</div>' +
                    '<div class="flex flex-col gap-2.5 rounded-lg bg-light-background/70 p-gutter-md max-h-[55vh] overflow-y-auto">' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">1. Nama Pelatihan</span><p class="font-label text-label-md text-light-primary">' + escapeHtml(row.training_name) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">2. Nama Lengkap (Beserta Gelar)</span><p class="font-title text-title-md text-light-on-surface">' + escapeHtml(row.name) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">3. NIK (Nomor Induk KTP)</span><p class="font-mono text-body-md text-light-on-surface tabular-nums">' + escapeHtml(row.nik) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">4. Asal Instansi</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.institution) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">5. Alamat</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.address) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">6. Nomor Hand Phone (WA Aktif)</span><p class="font-body text-body-md text-light-on-surface tabular-nums">' + escapeHtml(row.phone) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">7. Email</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.email) + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">8. Bukti Pembayaran</span><p class="font-body text-body-md text-light-on-surface">' + escapeHtml(row.payment_proof_file || 'Belum diunggah') + '</p></div>' +
                        '<div><span class="text-body-sm text-light-on-surface-variant">9. Nominal Pembayaran</span><p class="font-label text-label-lg text-light-on-surface tabular-nums">' + formatRupiah(row.payment_amount) + '</p></div>' +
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
            trainingSelect.addEventListener('change', applyFilters);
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
                const headers = ['Kode', 'Nama Pelatihan', 'Nama Lengkap (Beserta Gelar)', 'NIK', 'Asal Instansi', 'Alamat', 'No HP (WA Aktif)', 'Email', 'Bukti Pembayaran', 'Nominal Pembayaran', 'Tanggal Daftar', 'Status'];
                const lines = [headers.join(',')].concat(filtered.map(function (r) {
                    return [r.code, r.training_name, r.name, r.nik, r.institution, r.address, r.phone, r.email, r.payment_proof_file || '-', r.payment_amount, r.registered_at, r.status]
                        .map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(',');
                }));
                const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'data-pelatihan-diklit.csv';
                a.click();
                URL.revokeObjectURL(url);
            });

            renderTable();
        })();
    </script>
@endpush
