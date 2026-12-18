@extends('layouts.app')

@section('title', 'Pendaftaran ' . $moduleName . ' — Diklit RSD dr. Soebandi Jember')

@section('page-header')
    <div class="animate-enter stagger-1 flex flex-col gap-gutter-xs">
        <div class="flex items-center gap-gutter-xs">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-brand-pink-soft text-light-on-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $moduleIcon }}</span>
                {{ $moduleName }} · Form Builder
            </span>
        </div>
        <h1 data-design-text-token="display-lg"
            class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
            Pendaftaran {{ $moduleName }}
        </h1>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
            Atur daftar pertanyaan pendaftaran {{ strtolower($moduleName) }}, jenis jawaban (Freetext, Opsi, Tanggal, atau File), dan urutan tampilan dengan drag &amp; drop.
        </p>
    </div>

    <div class="animate-enter stagger-1 flex flex-wrap items-center gap-gutter-sm">
        <a href="{{ $dataRoute }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-light-surface-container-lowest shadow-card text-light-on-surface font-label text-label-md transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">table_chart</span>
            <span>Lihat Data</span>
        </a>
        <button id="btn-reset-questions" type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-light-surface-container-lowest shadow-card text-light-on-surface-variant font-label text-label-md transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-on-surface">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
            <span>Reset</span>
        </button>
        <button id="btn-save-questions" type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-brand-pink-soft text-light-on-primary-container font-label text-label-md transition-colors duration-state-change hover:bg-brand-pink-tint">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>Simpan Susunan</span>
        </button>
        <button id="btn-add-question" type="button"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-md bg-light-primary-container text-white font-label text-label-md shadow-card transition-all duration-state-change hover:opacity-95 active:scale-95">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Pertanyaan</span>
        </button>
    </div>
@endsection

@section('content')
    <!-- Toast Feedback -->
    <div id="builder-toast" hidden=""
        class="fixed bottom-6 right-6 z-50 flex items-center gap-gutter-sm px-4 py-3 rounded-xl bg-light-inverse-surface text-light-inverse-on-surface shadow-lg font-label text-label-md">
        <span class="material-symbols-outlined text-title-md text-dark-tertiary" aria-hidden="true">check_circle</span>
        <span id="builder-toast-text">Susunan pertanyaan berhasil disimpan.</span>
    </div>

    @hasSection('before-builder')
        @yield('before-builder')
    @endif

    <main class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        @include('partials.form-builder.builder')
        @include('partials.form-builder.preview')
    </main>

    @include('partials.form-builder.modal')
@endsection

@push('scripts')
    <script>
        (function () {
            const STORAGE_KEY = @json($storageKey);
            const DEFAULT_QUESTIONS = @json($questions);
            const SYNC_URL = @json($syncUrl ?? null);
            const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            let questions = loadQuestions();
            let editingIndex = null;
            let draggedIndex = null;
            let modalOptions = [];

            const listEl = document.getElementById('question-list');
            const emptyEl = document.getElementById('question-empty');
            const previewEl = document.getElementById('question-preview-fields');
            const countBadgeEl = document.getElementById('question-count-badge');
            const summaryFreetextEl = document.getElementById('summary-count-freetext');
            const summaryOptionEl = document.getElementById('summary-count-option');
            const summaryDateEl = document.getElementById('summary-count-date');
            const summaryFileEl = document.getElementById('summary-count-file');

            const modalEl = document.getElementById('question-modal');
            const modalTitleEl = document.getElementById('question-modal-title');
            const formEl = document.getElementById('question-modal-form');
            const inputLabel = document.getElementById('q-label');
            const inputType = document.getElementById('q-type');
            const inputSubtype = document.getElementById('q-subtype');
            const subtypeWrap = document.getElementById('q-subtype-wrap');
            const inputPlaceholder = document.getElementById('q-placeholder');
            const placeholderWrap = document.getElementById('q-placeholder-wrap');
            const inputRequired = document.getElementById('q-required');

            const optionsSection = document.getElementById('q-options-section');
            const optionsListEl = document.getElementById('q-options-list');
            const newOptionInput = document.getElementById('q-new-option');
            const btnAddOption = document.getElementById('btn-add-option');

            const fileSection = document.getElementById('q-file-section');
            const inputAccept = document.getElementById('q-accept');
            const inputMaxSize = document.getElementById('q-max-size');

            const toastEl = document.getElementById('builder-toast');
            const toastTextEl = document.getElementById('builder-toast-text');
            let toastTimer = null;

            function clone(data) {
                return JSON.parse(JSON.stringify(data));
            }

            function loadQuestions() {
                try {
                    const saved = localStorage.getItem(STORAGE_KEY);
                    if (saved) {
                        const parsed = JSON.parse(saved);
                        if (Array.isArray(parsed)) {
                            const defaultMap = new Map(DEFAULT_QUESTIONS.map(function (q) { return [q.id, q]; }));
                            const merged = parsed.map(function (q) {
                                const def = defaultMap.get(q.id);
                                if (q.id === 'plt-1' && def) {
                                    q.options = clone(def.options);
                                }
                                if (def && def.locked) {
                                    q.locked = true;
                                    q.required = true;
                                    q.type = def.type;
                                    q.subtype = def.subtype;
                                }
                                return q;
                            });
                            DEFAULT_QUESTIONS.forEach(function (def) {
                                if (def.locked && !merged.some(function (m) { return m.id === def.id; })) {
                                    merged.push(clone(def));
                                }
                            });
                            return merged;
                        }
                    }
                } catch (e) {
                    // Fallback to defaults if storage unavailable
                }
                return clone(DEFAULT_QUESTIONS);
            }

            function persistQuestions() {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(questions));
                } catch (e) {
                    // Ignore storage quota errors
                }
            }

            function showToast(message) {
                toastTextEl.textContent = message;
                toastEl.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () {
                    toastEl.hidden = true;
                }, 2600);
            }

            function escapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function getTypeMeta(type) {
                switch (type) {
                    case 'option':
                        return {
                            label: 'Opsi / Pilihan',
                            icon: 'checklist',
                            badgeClass: 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
                        };
                    case 'date':
                        return {
                            label: 'Tanggal (Date)',
                            icon: 'calendar_today',
                            badgeClass: 'bg-sky-50 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
                        };
                    case 'file':
                        return {
                            label: 'Upload File',
                            icon: 'upload_file',
                            badgeClass: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
                        };
                    default:
                        return {
                            label: 'Freetext',
                            icon: 'short_text',
                            badgeClass: 'bg-brand-pink-soft text-light-on-primary-container',
                        };
                }
            }

            function renderAll() {
                renderQuestionList();
                renderPreview();
                updateSummary();
            }

            function updateSummary() {
                if (countBadgeEl) countBadgeEl.textContent = questions.length + ' Pertanyaan';
                if (summaryFreetextEl) {
                    summaryFreetextEl.textContent = questions.filter(function (q) { return q.type === 'freetext' && q.subtype !== 'daterange' && q.subtype !== 'date'; }).length;
                }
                if (summaryOptionEl) {
                    summaryOptionEl.textContent = questions.filter(function (q) { return q.type === 'option'; }).length;
                }
                if (summaryDateEl) {
                    summaryDateEl.textContent = questions.filter(function (q) { return q.type === 'date' || q.subtype === 'date' || q.subtype === 'daterange'; }).length;
                }
                if (summaryFileEl) {
                    summaryFileEl.textContent = questions.filter(function (q) { return q.type === 'file'; }).length;
                }
            }

            function moveQuestion(fromIndex, toIndex) {
                if (fromIndex === toIndex || toIndex < 0 || toIndex >= questions.length) return;
                const moved = questions.splice(fromIndex, 1)[0];
                questions.splice(toIndex, 0, moved);
                persistQuestions();
                renderAll();
            }

            function renderQuestionList() {
                listEl.innerHTML = '';
                emptyEl.hidden = questions.length > 0;

                questions.forEach(function (q, index) {
                    const meta = getTypeMeta(q.type);
                    const card = document.createElement('div');
                    card.className = 'question-item group rounded-xl bg-light-background/90 border border-transparent p-gutter-md flex flex-col gap-gutter-sm transition-all duration-state-change hover:bg-light-surface-container-lowest hover:shadow-card';
                    card.setAttribute('draggable', 'true');
                    card.dataset.index = String(index);

                    let detailHtml = '';
                    if (q.type === 'date' || (q.type === 'freetext' && (q.subtype === 'date' || q.subtype === 'daterange'))) {
                        const dateMode = q.subtype === 'daterange' ? 'Rentang Tanggal (Start – End Date)' : 'Tanggal Tunggal (Date)';
                        detailHtml = '<span class="text-body-sm text-light-on-surface-variant">Format: <strong class="font-semibold text-light-on-surface">' + escapeHtml(dateMode) + '</strong></span>';
                    } else if (q.type === 'freetext') {
                        const subLabel = q.subtype === 'textarea' ? 'Paragraf Panjang'
                            : q.subtype === 'tel' ? 'Nomor HP / Telepon'
                            : q.subtype === 'email' ? 'Email'
                            : q.subtype === 'number' ? 'Angka'
                            : 'Teks Singkat';
                        detailHtml = '<span class="text-body-sm text-light-on-surface-variant">Format: <strong class="font-semibold text-light-on-surface">' + escapeHtml(subLabel) + '</strong>' +
                            (q.placeholder ? ' · Placeholder: "' + escapeHtml(q.placeholder) + '"' : '') + '</span>';
                    } else if (q.type === 'option') {
                        const opts = (q.options || []).map(function (opt) {
                            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-surface-container-lowest text-label-sm text-light-on-surface">' + escapeHtml(opt) + '</span>';
                        }).join('');
                        const modeLabel = q.subtype === 'radio' ? 'Radio Pilihan' : 'Dropdown';
                        detailHtml = '<div class="flex flex-wrap items-center gap-1.5">' +
                            '<span class="text-body-sm text-light-on-surface-variant mr-1">' + escapeHtml(modeLabel) + ':</span>' +
                            (opts || '<span class="text-body-sm text-light-error">Belum ada opsi</span>') +
                            '</div>';
                    } else if (q.type === 'file') {
                        detailHtml = '<span class="text-body-sm text-light-on-surface-variant">Ekstensi: <strong class="font-semibold text-light-on-surface">' +
                            escapeHtml(q.accept || '.pdf,.jpg,.png') + '</strong> · Maks. ' + escapeHtml(q.maxSizeMb || 2) + ' MB</span>';
                    }

                    card.innerHTML =
                        '<div class="flex items-start justify-between gap-gutter-sm">' +
                            '<div class="flex items-start gap-gutter-sm min-w-0 flex-1">' +
                                '<button type="button" data-drag-handle="" title="Seret untuk mengubah urutan" aria-label="Seret pertanyaan ' + (index + 1) + '"' +
                                    ' class="mt-0.5 inline-flex items-center justify-center w-8 h-8 rounded-lg bg-light-surface-container-lowest text-light-on-surface-variant cursor-grab active:cursor-grabbing hover:bg-brand-pink-soft hover:text-light-primary shrink-0">' +
                                    '<span class="material-symbols-outlined text-title-md" aria-hidden="true">drag_indicator</span>' +
                                '</button>' +
                                '<div class="flex flex-col gap-1 min-w-0 flex-1">' +
                                    '<div class="flex flex-wrap items-center gap-1.5">' +
                                        '<span class="inline-flex items-center justify-center min-w-[28px] h-6 px-2 rounded-full bg-light-primary-container text-white font-label text-label-sm tabular-nums">#' + (index + 1) + '</span>' +
                                        '<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-label text-label-sm ' + meta.badgeClass + '">' +
                                            '<span class="material-symbols-outlined text-[14px]" aria-hidden="true">' + meta.icon + '</span>' +
                                            escapeHtml(meta.label) +
                                        '</span>' +
                                        '<button type="button" data-action="toggle-required" data-index="' + index + '" ' + (q.locked ? 'disabled' : '') + ' title="' + (q.locked ? 'Wajib & terkunci (untuk notifikasi email)' : 'Klik untuk ubah status wajib') + '"' +
                                            ' class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-label text-label-sm transition-colors ' +
                                            (q.required
                                                ? 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300'
                                                : 'bg-light-surface-container-lowest text-light-on-surface-variant') +
                                            (q.locked ? ' cursor-not-allowed' : '') + '">' +
                                            (q.locked ? '<span class="material-symbols-outlined text-[12px]" aria-hidden="true">lock</span>' : '') +
                                            (q.required ? 'Wajib' : 'Opsional') +
                                        '</button>' +
                                        (q.locked ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-light-surface-container-lowest text-light-on-surface-variant font-label text-label-sm"><span class="material-symbols-outlined text-[12px]" aria-hidden="true">verified_user</span>Terkunci</span>' : '') +
                                    '</div>' +
                                    '<h3 class="font-title text-title-md text-light-on-surface leading-snug">' + escapeHtml(q.label) + '</h3>' +
                                    '<div class="pt-0.5">' + detailHtml + '</div>' +
                                '</div>' +
                            '</div>' +
                            '<div class="flex items-center gap-1 shrink-0">' +
                                '<button type="button" data-action="move-up" data-index="' + index + '" ' + (index === 0 ? 'disabled' : '') + ' title="Naikkan urutan" aria-label="Naikkan urutan"' +
                                    ' class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-container-lowest/90 text-light-on-surface-variant transition-colors hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">' +
                                    '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_upward</span>' +
                                '</button>' +
                                '<button type="button" data-action="move-down" data-index="' + index + '" ' + (index === questions.length - 1 ? 'disabled' : '') + ' title="Turunkan urutan" aria-label="Turunkan urutan"' +
                                    ' class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-container-lowest/90 text-light-on-surface-variant transition-colors hover:bg-brand-pink-soft hover:text-light-primary disabled:opacity-35 disabled:pointer-events-none">' +
                                    '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_downward</span>' +
                                '</button>' +
                                '<button type="button" data-action="edit" data-index="' + index + '" title="Edit pertanyaan" aria-label="Edit pertanyaan"' +
                                    ' class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-container-lowest/90 text-light-on-surface-variant transition-colors hover:bg-brand-pink-soft hover:text-light-primary">' +
                                    '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>' +
                                '</button>' +
                                (q.locked
                                    ? '<button type="button" disabled title="Pertanyaan Email wajib terkunci dan tidak dapat dihapus" aria-label="Terkunci"' +
                                        ' class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-container-lowest/60 text-light-outline cursor-not-allowed opacity-60">' +
                                        '<span class="material-symbols-outlined text-[17px]" aria-hidden="true">lock</span>' +
                                      '</button>'
                                    : '<button type="button" data-action="delete" data-index="' + index + '" title="Hapus pertanyaan" aria-label="Hapus pertanyaan"' +
                                        ' class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-light-surface-container-lowest/90 text-light-on-surface-variant transition-colors hover:bg-light-error-container hover:text-light-error">' +
                                        '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>' +
                                      '</button>') +
                            '</div>' +
                        '</div>';

                    // HTML5 Drag & Drop handlers
                    card.addEventListener('dragstart', function (e) {
                        draggedIndex = index;
                        card.classList.add('opacity-50', 'scale-[0.99]');
                        e.dataTransfer.effectAllowed = 'move';
                        e.dataTransfer.setData('text/plain', String(index));
                    });

                    card.addEventListener('dragend', function () {
                        draggedIndex = null;
                        card.classList.remove('opacity-50', 'scale-[0.99]');
                        listEl.querySelectorAll('.question-item').forEach(function (item) {
                            item.classList.remove('border-brand-pink', 'bg-brand-pink-soft/40', 'ring-2', 'ring-brand-pink/40');
                        });
                    });

                    card.addEventListener('dragover', function (e) {
                        e.preventDefault();
                        e.dataTransfer.dropEffect = 'move';
                        if (draggedIndex !== null && draggedIndex !== index) {
                            card.classList.add('border-brand-pink', 'bg-brand-pink-soft/40', 'ring-2', 'ring-brand-pink/40');
                        }
                    });

                    card.addEventListener('dragleave', function () {
                        card.classList.remove('border-brand-pink', 'bg-brand-pink-soft/40', 'ring-2', 'ring-brand-pink/40');
                    });

                    card.addEventListener('drop', function (e) {
                        e.preventDefault();
                        card.classList.remove('border-brand-pink', 'bg-brand-pink-soft/40', 'ring-2', 'ring-brand-pink/40');
                        if (draggedIndex !== null && draggedIndex !== index) {
                            moveQuestion(draggedIndex, index);
                            showToast('Urutan pertanyaan diperbarui ke posisi #' + (index + 1));
                        }
                    });

                    listEl.appendChild(card);
                });
            }

            function renderPreview() {
                if (questions.length === 0) {
                    previewEl.innerHTML = '<p class="text-body-sm text-light-on-surface-variant text-center py-6">Tambahkan pertanyaan untuk melihat pratinjau form pendaftaran.</p>';
                    return;
                }

                previewEl.innerHTML = questions.map(function (q, index) {
                    const reqMark = q.required ? ' <span class="text-light-error">*</span>' : ' <span class="text-light-on-surface-variant font-normal text-body-sm">(Opsional)</span>';
                    let inputHtml = '';

                    if (q.type === 'date' || q.subtype === 'date' || q.subtype === 'daterange') {
                        if (q.subtype === 'daterange') {
                            inputHtml = '<div class="grid grid-cols-2 gap-2">' +
                                '<div class="flex flex-col gap-1"><span class="text-body-sm text-light-on-surface-variant">Tanggal Mulai</span><input type="date" class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-sm text-light-on-surface focus:border-brand-pink focus:ring-brand-pink"></div>' +
                                '<div class="flex flex-col gap-1"><span class="text-body-sm text-light-on-surface-variant">Tanggal Selesai</span><input type="date" class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-sm text-light-on-surface focus:border-brand-pink focus:ring-brand-pink"></div>' +
                                '</div>';
                        } else {
                            inputHtml = '<input type="date" class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">';
                        }
                    } else if (q.type === 'freetext') {
                        if (q.subtype === 'textarea') {
                            inputHtml = '<textarea rows="2" placeholder="' + escapeHtml(q.placeholder || 'Tulis jawaban...') + '" class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-brand-pink focus:ring-brand-pink"></textarea>';
                        } else {
                            const htmlType = ['tel', 'email', 'number'].includes(q.subtype) ? q.subtype : 'text';
                            inputHtml = '<input type="' + htmlType + '" placeholder="' + escapeHtml(q.placeholder || 'Tulis jawaban...') + '" class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-brand-pink focus:ring-brand-pink">';
                        }
                    } else if (q.type === 'option') {
                        const opts = q.options || [];
                        if (q.subtype === 'radio') {
                            inputHtml = '<div class="flex flex-col gap-1.5">' + opts.map(function (opt) {
                                return '<label class="flex items-center gap-2 rounded-lg bg-light-background/90 px-3 py-2 text-body-sm text-light-on-surface cursor-pointer hover:bg-brand-pink-soft/70">' +
                                    '<input type="radio" name="preview_' + escapeHtml(q.id) + '" class="text-light-primary focus:ring-brand-pink">' +
                                    '<span>' + escapeHtml(opt) + '</span>' +
                                    '</label>';
                            }).join('') + '</div>';
                        } else {
                            inputHtml = '<select class="w-full rounded-lg border border-light-outline-variant/50 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">' +
                                '<option value="">' + escapeHtml(q.placeholder || '-- Pilih salah satu --') + '</option>' +
                                opts.map(function (opt) { return '<option>' + escapeHtml(opt) + '</option>'; }).join('') +
                                '</select>';
                        }
                    } else if (q.type === 'file') {
                        inputHtml = '<label class="flex flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-brand-pink-tint bg-light-background/90 px-4 py-4 text-center cursor-pointer hover:bg-brand-pink-soft/50 hover:border-brand-pink transition-colors">' +
                            '<span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">cloud_upload</span>' +
                            '<span class="font-label text-label-md text-light-on-surface">Pilih atau seret file ke sini</span>' +
                            '<span class="text-body-sm text-light-on-surface-variant">' + escapeHtml(q.accept || '.pdf,.jpg,.png') + ' · Maks. ' + escapeHtml(q.maxSizeMb || 2) + ' MB</span>' +
                            '<input type="file" accept="' + escapeHtml(q.accept || '.pdf,.jpg,.png') + '" class="sr-only">' +
                            '</label>';
                    }

                    return '<div class="flex flex-col gap-1.5">' +
                        '<label class="font-label text-label-md text-light-on-surface">' +
                        '<span class="text-light-primary mr-1">' + (index + 1) + '.</span>' +
                        escapeHtml(q.label) + reqMark +
                        '</label>' +
                        inputHtml +
                        '</div>';
                }).join('');
            }

            listEl.addEventListener('click', function (e) {
                const btn = e.target.closest('button[data-action]');
                if (!btn) return;
                const action = btn.dataset.action;
                const idx = parseInt(btn.dataset.index, 10);

                if (action === 'move-up') {
                    moveQuestion(idx, idx - 1);
                } else if (action === 'move-down') {
                    moveQuestion(idx, idx + 1);
                } else if (action === 'toggle-required') {
                    if (questions[idx].locked) {
                        showToast('Pertanyaan Email wajib diisi dan tidak dapat diubah menjadi opsional.');
                        return;
                    }
                    questions[idx].required = !questions[idx].required;
                    persistQuestions();
                    renderAll();
                } else if (action === 'edit') {
                    openModal(idx);
                } else if (action === 'delete') {
                    if (questions[idx].locked) {
                        showToast('Pertanyaan Email terkunci dan tidak dapat dihapus.');
                        return;
                    }
                    const removed = questions.splice(idx, 1)[0];
                    persistQuestions();
                    renderAll();
                    showToast('Pertanyaan "' + removed.label + '" dihapus.');
                }
            });

            function syncModalSections() {
                const type = inputType.value;
                optionsSection.hidden = type !== 'option';
                fileSection.hidden = type !== 'file';
                placeholderWrap.hidden = type === 'date' || (type === 'option' && inputSubtype.value === 'radio');

                if (type === 'freetext') {
                    subtypeWrap.hidden = false;
                    inputSubtype.innerHTML =
                        '<option value="text">Teks Singkat</option>' +
                        '<option value="textarea">Paragraf Panjang</option>' +
                        '<option value="tel">Nomor HP / Telepon</option>' +
                        '<option value="email">Email</option>' +
                        '<option value="number">Angka</option>';
                } else if (type === 'date') {
                    subtypeWrap.hidden = false;
                    inputSubtype.innerHTML =
                        '<option value="date">Tanggal Tunggal (Date)</option>' +
                        '<option value="daterange">Rentang Tanggal (Start – End Date)</option>';
                } else if (type === 'option') {
                    subtypeWrap.hidden = false;
                    inputSubtype.innerHTML =
                        '<option value="select">Dropdown Select</option>' +
                        '<option value="radio">Pilihan Ganda (Radio)</option>';
                } else {
                    subtypeWrap.hidden = true;
                }
            }

            function renderModalOptions() {
                optionsListEl.innerHTML = modalOptions.map(function (opt, idx) {
                    return '<div class="flex items-center gap-2">' +
                        '<input type="text" data-option-idx="' + idx + '" value="' + escapeHtml(opt) + '" class="flex-1 rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-1.5 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">' +
                        '<button type="button" data-remove-option="' + idx + '" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-error-container hover:text-light-error" aria-label="Hapus opsi">' +
                            '<span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>' +
                        '</button>' +
                        '</div>';
                }).join('');
            }

            function openModal(index) {
                editingIndex = typeof index === 'number' ? index : null;
                const item = editingIndex !== null ? questions[editingIndex] : {
                    id: 'q-' + Date.now(),
                    label: '',
                    type: 'freetext',
                    subtype: 'text',
                    required: true,
                    placeholder: '',
                    options: ['Opsi 1', 'Opsi 2'],
                    accept: '.pdf,.jpg,.jpeg,.png',
                    maxSizeMb: 2,
                };

                const isLocked = Boolean(item.locked);
                modalTitleEl.textContent = editingIndex !== null ? 'Edit Pertanyaan #' + (editingIndex + 1) : 'Tambah Pertanyaan Baru';
                inputLabel.value = item.label || '';
                inputType.value = (item.subtype === 'date' || item.subtype === 'daterange') ? 'date' : (item.type || 'freetext');
                syncModalSections();
                if (item.subtype && inputSubtype.querySelector('option[value="' + item.subtype + '"]')) {
                    inputSubtype.value = item.subtype;
                }
                inputPlaceholder.value = item.placeholder || '';
                inputRequired.checked = isLocked ? true : Boolean(item.required);
                inputType.disabled = isLocked;
                inputSubtype.disabled = isLocked;
                inputRequired.disabled = isLocked;
                const lockNoteEl = document.getElementById('q-lock-note');
                if (lockNoteEl) lockNoteEl.hidden = !isLocked;
                modalOptions = clone(item.options && item.options.length ? item.options : ['Opsi 1', 'Opsi 2']);
                renderModalOptions();
                inputAccept.value = item.accept || '.pdf,.jpg,.jpeg,.png';
                inputMaxSize.value = item.maxSizeMb || 2;
                placeholderWrap.hidden = inputType.value === 'date' || (inputType.value === 'option' && inputSubtype.value === 'radio');

                modalEl.hidden = false;
                inputLabel.focus();
            }

            function closeModal() {
                modalEl.hidden = true;
                editingIndex = null;
            }

            inputType.addEventListener('change', syncModalSections);
            inputSubtype.addEventListener('change', function () {
                placeholderWrap.hidden = inputType.value === 'date' || (inputType.value === 'option' && inputSubtype.value === 'radio');
            });

            btnAddOption.addEventListener('click', function () {
                const val = newOptionInput.value.trim();
                if (!val) return;
                modalOptions.push(val);
                newOptionInput.value = '';
                renderModalOptions();
            });

            newOptionInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    btnAddOption.click();
                }
            });

            optionsListEl.addEventListener('input', function (e) {
                if (e.target.dataset.optionIdx !== undefined) {
                    modalOptions[parseInt(e.target.dataset.optionIdx, 10)] = e.target.value;
                }
            });

            optionsListEl.addEventListener('click', function (e) {
                const removeBtn = e.target.closest('button[data-remove-option]');
                if (!removeBtn) return;
                modalOptions.splice(parseInt(removeBtn.dataset.removeOption, 10), 1);
                renderModalOptions();
            });

            formEl.addEventListener('submit', function (e) {
                e.preventDefault();
                const label = inputLabel.value.trim();
                if (!label) return;

                const existing = editingIndex !== null ? questions[editingIndex] : null;
                const isLocked = Boolean(existing && existing.locked);
                const type = isLocked ? existing.type : inputType.value;
                const payload = {
                    id: existing ? existing.id : 'q-' + Date.now(),
                    label: label,
                    type: type,
                    subtype: isLocked ? existing.subtype : (type === 'file' ? 'file' : inputSubtype.value),
                    required: isLocked ? true : inputRequired.checked,
                    locked: isLocked,
                    placeholder: inputPlaceholder.value.trim(),
                    options: type === 'option' ? modalOptions.map(function (o) { return o.trim(); }).filter(Boolean) : [],
                    accept: type === 'file' ? (inputAccept.value.trim() || '.pdf,.jpg,.png') : '',
                    maxSizeMb: type === 'file' ? (parseInt(inputMaxSize.value, 10) || 2) : 2,
                };

                if (editingIndex !== null) {
                    questions[editingIndex] = payload;
                    showToast('Pertanyaan "' + payload.label + '" diperbarui.');
                } else {
                    questions.push(payload);
                    showToast('Pertanyaan baru ditambahkan ke urutan #' + questions.length + '.');
                }

                persistQuestions();
                renderAll();
                closeModal();
            });

            document.getElementById('btn-add-question').addEventListener('click', function () { openModal(null); });
            document.getElementById('btn-close-modal').addEventListener('click', closeModal);
            document.getElementById('btn-cancel-modal').addEventListener('click', closeModal);
            modalEl.addEventListener('click', function (e) {
                if (e.target === modalEl) closeModal();
            });

            async function syncQuestionsToServer() {
                if (!SYNC_URL) return null;
                try {
                    const res = await fetch(SYNC_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({ questions: questions }),
                    });
                    if (!res.ok) return null;
                    return await res.json();
                } catch (e) {
                    return null;
                }
            }

            document.getElementById('btn-save-questions').addEventListener('click', async function () {
                persistQuestions();
                const result = await syncQuestionsToServer();
                showToast(result && result.message
                    ? result.message
                    : 'Susunan ' + questions.length + ' pertanyaan berhasil disimpan.');
            });

            document.getElementById('btn-reset-questions').addEventListener('click', async function () {
                questions = clone(DEFAULT_QUESTIONS);
                persistQuestions();
                renderAll();
                await syncQuestionsToServer();
                showToast('Daftar pertanyaan dikembalikan ke pengaturan awal.');
            });

            const btnCopyLink = document.getElementById('btn-copy-public-link');
            if (btnCopyLink) {
                btnCopyLink.addEventListener('click', async function () {
                    const url = btnCopyLink.getAttribute('data-copy-url') || '';
                    try {
                        await navigator.clipboard.writeText(url);
                        showToast('Link form publik berhasil disalin.');
                    } catch (e) {
                        showToast('Salin manual link: ' + url);
                    }
                });
            }

            renderAll();
        })();
    </script>
@endpush
