<!-- Modal: Detail Pendaftar -->
<div id="participant-modal" hidden="" role="dialog" aria-modal="true" aria-labelledby="participant-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/40 backdrop-blur-[2px] p-gutter-md">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
        <header class="flex items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant/40">
            <h2 id="participant-modal-title" class="font-title text-title-lg text-light-on-surface">
                {{ $modalTitle ?? 'Detail Pendaftar' }}
            </h2>
            <button id="btn-close-participant-modal" type="button" aria-label="Tutup detail"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </header>

        <div id="participant-modal-body" class="flex flex-col gap-gutter-md"></div>

        <div class="flex items-center justify-end pt-gutter-sm border-t border-light-outline-variant/40">
            <button id="btn-ok-participant-modal" type="button"
                class="px-5 py-2 rounded-full bg-light-primary-container text-white font-label text-label-md hover:opacity-95">
                Tutup
            </button>
        </div>
    </div>
</div>
