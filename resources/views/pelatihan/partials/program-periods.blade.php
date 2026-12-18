<!-- Pelatihan Period Manager Card -->
<section aria-label="Pengaturan Periode Pelatihan"
    class="animate-enter stagger-2 mb-gutter-lg rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md">
    <header class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            <div class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">date_range</span>
            </div>
            <div class="flex flex-col">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                    Periode &amp; Daftar Pelatihan
                </h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                    Hanya pelatihan dengan status <strong class="font-semibold text-light-on-surface">Dibuka</strong> (hari ini berada di antara Start Date &amp; End Date) yang muncul di dropdown pendaftaran publik.
                </p>
            </div>
        </div>

        <button id="btn-add-program" type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-brand-pink-soft text-light-on-primary-container font-label text-label-md hover:bg-brand-pink-tint transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Pelatihan</span>
        </button>
    </header>

    @if (session('program_notice'))
        <div role="status" class="rounded-lg bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 px-4 py-2.5 font-label text-label-md flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
            <span>{{ session('program_notice') }}</span>
        </div>
    @endif

    @if ($errors->has('program') || $errors->has('name') || $errors->has('start_date') || $errors->has('end_date'))
        <div role="alert" class="rounded-lg bg-light-error-container text-light-on-error-container px-4 py-2.5 font-body text-body-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-light-outline-variant/50">
                    <th class="py-2.5 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Nama Pelatihan</th>
                    <th class="py-2.5 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Periode (Start – End Date)</th>
                    <th class="py-2.5 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Biaya &amp; Kuota</th>
                    <th class="py-2.5 px-3 font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Status Dropdown</th>
                    <th class="py-2.5 px-3 text-right font-label text-body-sm font-medium text-light-on-surface-variant whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody id="program-periods-tbody" class="divide-y divide-light-outline-variant/40">
                @foreach ($programs as $prog)
                    @php
                        $statusBadge = match ($prog['status']) {
                            'Dibuka' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
                            'Akan Datang' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
                            'Ditutup' => 'bg-brand-pink-soft text-light-primary',
                            default => 'bg-light-background text-light-on-surface-variant',
                        };
                    @endphp
                    <tr data-program-row="" class="transition-colors hover:bg-light-background/70">
                        <td class="py-3 px-3">
                            <div class="flex flex-col">
                                <span class="font-label text-label-md text-light-on-surface">{{ $prog['name'] }}</span>
                                <span class="font-mono text-body-sm text-light-on-surface-variant">{{ $prog['code'] }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-3 font-body text-body-sm text-light-on-surface tabular-nums whitespace-nowrap">
                            {{ $prog['start_label'] }} &ndash; {{ $prog['end_label'] }}
                        </td>
                        <td class="py-3 px-3 font-body text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">
                            Rp {{ number_format($prog['fee'], 0, ',', '.') }} &middot; {{ $prog['quota'] }} kursi
                        </td>
                        <td class="py-3 px-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm {{ $statusBadge }}">
                                {{ $prog['status'] }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap">
                            @if (!empty($prog['persisted']))
                                <div class="inline-flex items-center gap-1">
                                    <button type="button"
                                        data-edit-program='@json($prog)'
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-background text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary transition-colors"
                                        aria-label="Edit periode {{ $prog['name'] }}">
                                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">edit</span>
                                    </button>
                                    <form method="POST" action="{{ route('pelatihan.programs.destroy', $prog['id']) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-background text-light-on-surface-variant hover:bg-light-error-container hover:text-light-error transition-colors"
                                            aria-label="Hapus {{ $prog['name'] }}">
                                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="font-body text-body-sm text-light-outline">Contoh (belum migrasi)</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer (5 items per page) -->
    <footer id="program-periods-pagination"
        class="flex flex-wrap items-center justify-between gap-gutter-md pt-3 border-t border-light-outline-variant/40">
        <span id="program-periods-info" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan 1&ndash;{{ min(5, count($programs)) }} dari {{ count($programs) }} pelatihan
        </span>

        <div class="flex items-center gap-1.5">
            <button id="btn-prog-prev" type="button" aria-label="Halaman pelatihan sebelumnya"
                class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
            </button>
            <div id="program-periods-pages" class="flex items-center gap-1"></div>
            <button id="btn-prog-next" type="button" aria-label="Halaman pelatihan berikutnya"
                class="inline-flex items-center justify-center w-8 h-8 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
            </button>
        </div>
    </footer>
</section>

<!-- Modal: Add / Edit Program Periode Pelatihan -->
<div id="program-modal" hidden="" role="dialog" aria-modal="true" aria-labelledby="program-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/40 backdrop-blur-[2px] p-gutter-md">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
        <header class="flex items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant/40">
            <h2 id="program-modal-title" class="font-title text-title-lg text-light-on-surface">
                Tambah Pelatihan &amp; Periode
            </h2>
            <button id="btn-close-program-modal" type="button" aria-label="Tutup modal pelatihan"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </header>

        <form id="program-modal-form" method="POST" action="{{ route('pelatihan.programs.store') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <input id="program-method-input" type="hidden" name="_method" value="POST" disabled>

            <div class="flex flex-col gap-1.5">
                <label for="prog-name" class="font-label text-label-md text-light-on-surface">
                    Nama Pelatihan <span class="text-light-error">*</span>
                </label>
                <input id="prog-name" name="name" type="text" required placeholder="Contoh: Pelatihan ACLS"
                    class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1.5">
                    <label for="prog-start" class="font-label text-label-md text-light-on-surface">
                        Start Date <span class="text-light-error">*</span>
                    </label>
                    <input id="prog-start" name="start_date" type="date" required
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="prog-end" class="font-label text-label-md text-light-on-surface">
                        End Date <span class="text-light-error">*</span>
                    </label>
                    <input id="prog-end" name="end_date" type="date" required
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1.5">
                    <label for="prog-fee" class="font-label text-label-md text-light-on-surface">Biaya (Rp)</label>
                    <input id="prog-fee" name="fee" type="number" min="0" value="1500000"
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="prog-quota" class="font-label text-label-md text-light-on-surface">Kuota Peserta</label>
                    <input id="prog-quota" name="quota" type="number" min="1" value="30"
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input id="prog-active" name="is_active" type="checkbox" value="1" checked
                    class="rounded border-light-outline text-light-primary focus:ring-brand-pink">
                <span class="font-label text-label-md text-light-on-surface">Aktifkan pelatihan ini sesuai jadwal periode</span>
            </label>

            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant/40">
                <button id="btn-cancel-program-modal" type="button"
                    class="px-4 py-2 rounded-md text-light-on-surface-variant font-label text-label-md hover:bg-light-background">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-md bg-light-primary-container text-white font-label text-label-md hover:opacity-95">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                    <span>Simpan Pelatihan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('program-modal');
            const titleEl = document.getElementById('program-modal-title');
            const form = document.getElementById('program-modal-form');
            const methodInput = document.getElementById('program-method-input');
            const nameInput = document.getElementById('prog-name');
            const startInput = document.getElementById('prog-start');
            const endInput = document.getElementById('prog-end');
            const feeInput = document.getElementById('prog-fee');
            const quotaInput = document.getElementById('prog-quota');
            const activeInput = document.getElementById('prog-active');

            const storeUrl = @json(route('pelatihan.programs.store'));
            const updateUrlTemplate = @json(route('pelatihan.programs.update', ['pelatihan' => '__ID__']));

            function openCreate() {
                titleEl.textContent = 'Tambah Pelatihan & Periode';
                form.action = storeUrl;
                methodInput.disabled = true;
                nameInput.value = '';
                startInput.value = '';
                endInput.value = '';
                feeInput.value = '1500000';
                quotaInput.value = '30';
                activeInput.checked = true;
                modal.hidden = false;
                nameInput.focus();
            }

            function openEdit(prog) {
                titleEl.textContent = 'Edit Periode Pelatihan';
                form.action = updateUrlTemplate.replace('__ID__', prog.id);
                methodInput.value = 'PUT';
                methodInput.disabled = false;
                nameInput.value = prog.name || '';
                startInput.value = prog.start_date || '';
                endInput.value = prog.end_date || '';
                feeInput.value = prog.fee ?? 0;
                quotaInput.value = prog.quota ?? 30;
                activeInput.checked = Boolean(prog.is_active);
                modal.hidden = false;
                nameInput.focus();
            }

            function closeModal() {
                modal.hidden = true;
            }

            document.getElementById('btn-add-program')?.addEventListener('click', openCreate);
            document.getElementById('btn-close-program-modal')?.addEventListener('click', closeModal);
            document.getElementById('btn-cancel-program-modal')?.addEventListener('click', closeModal);
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            document.querySelectorAll('button[data-edit-program]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    try {
                        openEdit(JSON.parse(btn.getAttribute('data-edit-program')));
                    } catch (e) {}
                });
            });

            // Pagination (5 per page)
            const PER_PAGE = 5;
            const rows = Array.from(document.querySelectorAll('#program-periods-tbody tr[data-program-row]'));
            const infoEl = document.getElementById('program-periods-info');
            const pagesEl = document.getElementById('program-periods-pages');
            const prevBtn = document.getElementById('btn-prog-prev');
            const nextBtn = document.getElementById('btn-prog-next');
            let currentPage = 1;

            function renderProgramPage() {
                const total = rows.length;
                const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
                if (currentPage > totalPages) currentPage = totalPages;

                const start = (currentPage - 1) * PER_PAGE;
                const end = start + PER_PAGE;

                rows.forEach(function (tr, idx) {
                    tr.hidden = idx < start || idx >= end;
                });

                const fromNum = total === 0 ? 0 : start + 1;
                const toNum = Math.min(end, total);
                if (infoEl) {
                    infoEl.textContent = 'Menampilkan ' + fromNum + '–' + toNum + ' dari ' + total + ' pelatihan';
                }

                if (pagesEl) {
                    pagesEl.innerHTML = '';
                    for (let p = 1; p <= totalPages; p++) {
                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = String(p);
                        pageBtn.setAttribute('aria-label', 'Halaman ' + p);
                        pageBtn.className = p === currentPage
                            ? 'inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 rounded-md bg-light-primary-container text-white font-label text-body-sm tabular-nums'
                            : 'inline-flex items-center justify-center min-w-[32px] h-8 px-2.5 rounded-md border border-light-outline-variant/60 bg-light-surface-container-lowest text-light-on-surface font-label text-body-sm tabular-nums hover:bg-brand-pink-soft hover:text-light-primary';
                        pageBtn.addEventListener('click', function () {
                            currentPage = p;
                            renderProgramPage();
                        });
                        pagesEl.appendChild(pageBtn);
                    }
                }

                if (prevBtn) prevBtn.disabled = currentPage <= 1;
                if (nextBtn) nextBtn.disabled = currentPage >= totalPages;
            }

            prevBtn?.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderProgramPage();
                }
            });

            nextBtn?.addEventListener('click', function () {
                const totalPages = Math.max(1, Math.ceil(rows.length / PER_PAGE));
                if (currentPage < totalPages) {
                    currentPage++;
                    renderProgramPage();
                }
            });

            renderProgramPage();
        })();
    </script>
@endpush
