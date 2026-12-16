<!-- Right Panel: Live Form Preview (5 cols) -->
<aside class="animate-enter stagger-3 lg:col-span-5 lg:sticky lg:top-6 rounded-xl bg-light-surface-container-lowest p-gutter-lg shadow-card flex flex-col gap-gutter-md">
    <header class="flex items-start justify-between gap-gutter-md pb-gutter-xs">
        <div class="flex flex-col gap-1">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-brand-pink"></span>
                <h2 data-design-text-token="title-lg" class="font-title text-title-lg text-light-on-surface">
                    Pratinjau Form Pendaftaran
                </h2>
            </div>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">
                Tampilan form yang akan diisi oleh calon pendaftar {{ strtolower($moduleName) }} secara real-time.
            </p>
        </div>
    </header>

    <!-- Public Shareable Link Box -->
    <div class="rounded-lg bg-light-background p-3.5 flex flex-col gap-2">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-light-primary">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">public</span>
                <span>Link Form Publik (Tanpa Login)</span>
            </span>
            <div class="flex items-center gap-1.5 shrink-0">
                <button id="btn-copy-public-link" type="button" data-copy-url="{{ $publicFormUrl }}"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-light-surface-container-lowest shadow-card font-label text-label-sm text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors">
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">content_copy</span>
                    <span>Salin Link</span>
                </button>
                <a href="{{ $publicFormUrl }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-light-primary-container text-white font-label text-label-sm hover:opacity-95 transition-opacity">
                    <span>Buka</span>
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>
                </a>
            </div>
        </div>
        <code id="public-form-url-text" class="font-mono text-body-sm text-light-on-surface-variant break-all">{{ $publicFormUrl }}</code>
    </div>

    <form onsubmit="return false;" class="flex flex-col gap-gutter-md">
        <div id="question-preview-fields" class="flex flex-col gap-gutter-md"></div>

        <div class="pt-gutter-sm border-t border-light-outline-variant/40 flex items-center justify-end">
            <button type="button"
                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-light-primary-container text-white font-label text-label-md opacity-90 cursor-default">
                <span>Kirim Pendaftaran</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
            </button>
        </div>
    </form>
</aside>
