<!-- Left Panel: Question Builder List (7 cols) -->
<section class="animate-enter stagger-2 lg:col-span-7 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md">
    <header class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-xs">
        <div class="flex items-center gap-gutter-md">
            <div class="w-10 h-10 rounded-full bg-brand-pink-soft text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">tune</span>
            </div>
            <div class="flex flex-col">
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                    Susunan Pertanyaan
                </h2>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                    Seret ikon grip atau gunakan tombol panah untuk mengatur indeks urutan pertanyaan.
                </p>
            </div>
        </div>

        <span id="question-count-badge"
            class="inline-flex items-center px-3 py-1 rounded-full bg-brand-pink-soft text-light-on-primary-container font-label text-label-md tabular-nums">
            {{ count($questions) }} Pertanyaan
        </span>
    </header>

    <!-- Type Summary Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm">
        <div class="rounded-lg bg-light-background px-3.5 py-2.5 flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-variant">Freetext</span>
            <span id="summary-count-freetext" class="font-label text-label-lg text-light-on-surface tabular-nums">0</span>
        </div>
        <div class="rounded-lg bg-light-background px-3.5 py-2.5 flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-variant">Opsi</span>
            <span id="summary-count-option" class="font-label text-label-lg text-light-on-surface tabular-nums">0</span>
        </div>
        <div class="rounded-lg bg-light-background px-3.5 py-2.5 flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-variant">Tanggal</span>
            <span id="summary-count-date" class="font-label text-label-lg text-light-on-surface tabular-nums">0</span>
        </div>
        <div class="rounded-lg bg-light-background px-3.5 py-2.5 flex items-center justify-between">
            <span class="font-body text-body-sm text-light-on-surface-variant">File</span>
            <span id="summary-count-file" class="font-label text-label-lg text-light-on-surface tabular-nums">0</span>
        </div>
    </div>

    <!-- Draggable List -->
    <div id="question-list" class="flex flex-col gap-gutter-sm"></div>

    <!-- Empty State -->
    <div id="question-empty" hidden=""
        class="rounded-xl border border-dashed border-brand-pink-tint bg-light-background p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-display-lg text-light-outline" aria-hidden="true">quiz</span>
        <p class="font-title text-title-md text-light-on-surface">Belum ada pertanyaan</p>
        <p class="font-body text-body-sm text-light-on-surface-variant">Klik tombol "Tambah Pertanyaan" untuk mulai menyusun form pendaftaran.</p>
    </div>
</section>
