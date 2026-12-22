<!-- Modal: Detail Pendaftar -->
<div id="participant-modal" hidden="" role="dialog" aria-modal="true" aria-labelledby="participant-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/40 backdrop-blur-[2px] p-gutter-md">
    <div class="w-full max-w-2xl max-h-[calc(100vh-2rem)] rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-xl flex flex-col gap-gutter-md">
        <header class="shrink-0 flex items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant/40">
            <h2 id="participant-modal-title" class="font-title text-title-lg text-light-on-surface">
                {{ $modalTitle ?? 'Detail Pendaftar' }}
            </h2>
            <button id="btn-close-participant-modal" type="button" aria-label="Tutup detail"
                class="inline-flex items-center justify-center w-9 h-9 rounded-md text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </header>

        <div id="participant-modal-scroll" class="flex-1 min-h-0 overflow-y-auto pr-1 flex flex-col gap-gutter-md">
            <div id="participant-modal-body" class="flex flex-col gap-gutter-md break-words"></div>

            @if(auth()->user()?->isAdmin())
                <form id="participant-status-form" class="shrink-0 rounded-lg border border-light-outline-variant/60 bg-light-background/70 p-gutter-md flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="modal-status-select" class="font-label text-label-md text-light-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">fact_check</span>
                        <span>Perbarui Status Pendaftaran</span>
                    </label>
                    <span id="modal-status-recipient" class="font-mono text-body-sm text-light-on-surface-variant truncate max-w-full"></span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-2.5 items-start">
                    <select id="modal-status-select" name="status"
                        class="w-full h-10 px-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/70 font-body text-body-md text-light-on-surface focus:outline-none focus:ring-2 focus:ring-brand-pink">
                        @foreach (($statuses ?? \App\Support\RegistrationStatus::all()) as $statusOption)
                            <option value="{{ $statusOption }}">{{ $statusOption }}</option>
                        @endforeach
                    </select>
                    <button id="btn-save-status" type="submit"
                        class="h-10 px-4 rounded-lg bg-brand-pink text-white font-label text-label-md hover:opacity-95 disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-1.5 transition-opacity shrink-0">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span>
                        <span>Simpan Status</span>
                    </button>
                </div>

                <div>
                    <label for="modal-status-note" class="sr-only">Catatan status</label>
                    <input id="modal-status-note" type="text" maxlength="500"
                        placeholder="Catatan untuk pendaftar (opsional, disertakan di email)..."
                        class="w-full h-9 px-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 font-body text-body-sm text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-brand-pink">
                </div>

                <p id="modal-status-email-hint" class="font-body text-body-sm text-light-on-surface-variant flex items-start gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-light-primary mt-0.5 shrink-0" aria-hidden="true">mail</span>
                    <span id="modal-status-email-hint-text">Pilih status Terverifikasi atau Ditolak untuk mengirim notifikasi email ke pendaftar.</span>
                </p>
                <p id="modal-sample-notice" hidden class="font-body text-body-sm text-amber-700 dark:text-amber-300">
                    Data contoh tidak tersimpan di database, sehingga perubahan status tidak dapat dikirim ke server.
                </p>
                <p id="modal-status-feedback" hidden class="font-body text-body-sm"></p>
                </form>
            @endif
        </div>

        <div class="shrink-0 flex items-center justify-end pt-gutter-sm border-t border-light-outline-variant/40">
            <button id="btn-ok-participant-modal" type="button"
                class="px-5 py-2 rounded-md bg-light-primary-container text-white font-label text-label-md hover:opacity-95">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Lightbox: Full-size Image Preview -->
<div id="image-lightbox-modal" hidden="" role="dialog" aria-modal="true" aria-label="Pratinjau Gambar"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 backdrop-blur-sm p-4">
    <div class="relative w-full max-w-3xl flex flex-col gap-3">
        <div class="flex items-center justify-between text-white">
            <span id="lightbox-caption" class="font-label text-label-md truncate pr-4">Pratinjau Berkas</span>
            <div class="flex items-center gap-2 shrink-0">
                <a id="lightbox-download" href="#" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-white/15 hover:bg-white/25 font-label text-label-sm text-white transition-colors">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                    <span>Tab Baru</span>
                </a>
                <button id="btn-close-lightbox" type="button" aria-label="Tutup pratinjau gambar"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-white/15 hover:bg-white/25 text-white transition-colors">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                </button>
            </div>
        </div>
        <div class="rounded-xl bg-light-surface-container-lowest p-2 shadow-2xl flex items-center justify-center max-h-[82vh] overflow-hidden">
            <img id="lightbox-img" src="" alt="Pratinjau berkas" class="max-h-[78vh] w-auto object-contain rounded-lg">
        </div>
    </div>
</div>
