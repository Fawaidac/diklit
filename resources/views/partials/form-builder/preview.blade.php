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
