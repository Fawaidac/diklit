<!-- Modal: Add / Edit Pertanyaan -->
<div id="question-modal" hidden="" role="dialog" aria-modal="true" aria-labelledby="question-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center bg-light-scrim/40 backdrop-blur-[2px] p-gutter-md">
    <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg shadow-xl flex flex-col gap-gutter-md max-h-[90vh] overflow-y-auto">
        <header class="flex items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant/40">
            <h2 id="question-modal-title" class="font-title text-title-lg text-light-on-surface">
                Tambah Pertanyaan Baru
            </h2>
            <button id="btn-close-modal" type="button" aria-label="Tutup modal"
                class="inline-flex items-center justify-center w-9 h-9 rounded-full text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </header>

        <form id="question-modal-form" class="flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-1.5">
                <label for="q-label" class="font-label text-label-md text-light-on-surface">
                    Judul / Pertanyaan <span class="text-light-error">*</span>
                </label>
                <input id="q-label" type="text" required placeholder="Contoh: Nama Lengkap / Asal Instansi"
                    class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-1.5">
                    <label for="q-type" class="font-label text-label-md text-light-on-surface">Tipe Jawaban</label>
                    <select id="q-type"
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                        <option value="freetext">Freetext (Isian Bebas)</option>
                        <option value="option">Opsi (Pilihan)</option>
                        <option value="date">Tanggal (Date)</option>
                        <option value="file">File (Upload Berkas)</option>
                    </select>
                </div>

                <div id="q-subtype-wrap" class="flex flex-col gap-1.5">
                    <label for="q-subtype" class="font-label text-label-md text-light-on-surface">Format Tampilan</label>
                    <select id="q-subtype"
                        class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                    </select>
                </div>
            </div>

            <div id="q-placeholder-wrap" class="flex flex-col gap-1.5">
                <label for="q-placeholder" class="font-label text-label-md text-light-on-surface">
                    Placeholder / Petunjuk Pengisian
                </label>
                <input id="q-placeholder" type="text" placeholder="Opsional, misal: Contoh 081234567890"
                    class="w-full rounded-lg border border-light-outline-variant/70 bg-light-surface-container-lowest px-3 py-2 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
            </div>

            <!-- Options Editor (for type = option) -->
            <div id="q-options-section" hidden="" class="flex flex-col gap-2 rounded-lg bg-light-background p-gutter-md">
                <span class="font-label text-label-md text-light-on-surface">Daftar Opsi Jawaban</span>
                <div id="q-options-list" class="flex flex-col gap-2"></div>
                <div class="flex items-center gap-2 pt-1">
                    <input id="q-new-option" type="text" placeholder="Tambah opsi baru..."
                        class="flex-1 rounded-lg border border-light-outline-variant/60 bg-light-surface-container-lowest px-3 py-1.5 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                    <button id="btn-add-option" type="button"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-brand-pink-soft text-light-on-primary-container font-label text-label-md hover:bg-brand-pink-tint">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                        <span>Tambah</span>
                    </button>
                </div>
            </div>

            <!-- File Rules (for type = file) -->
            <div id="q-file-section" hidden="" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md rounded-lg bg-light-background p-gutter-md">
                <div class="flex flex-col gap-1.5">
                    <label for="q-accept" class="font-label text-label-md text-light-on-surface">Ekstensi File</label>
                    <input id="q-accept" type="text" value=".pdf,.jpg,.jpeg,.png" placeholder=".pdf,.jpg,.png"
                        class="w-full rounded-lg border border-light-outline-variant/60 bg-light-surface-container-lowest px-3 py-1.5 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="q-max-size" class="font-label text-label-md text-light-on-surface">Ukuran Maks (MB)</label>
                    <input id="q-max-size" type="number" min="1" max="20" value="2"
                        class="w-full rounded-lg border border-light-outline-variant/60 bg-light-surface-container-lowest px-3 py-1.5 text-body-md text-light-on-surface focus:border-brand-pink focus:ring-brand-pink">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                <input id="q-required" type="checkbox" class="rounded border-light-outline text-light-primary focus:ring-brand-pink">
                <span class="font-label text-label-md text-light-on-surface">Pertanyaan wajib diisi oleh pendaftar</span>
            </label>

            <div id="q-lock-note" hidden="" class="rounded-lg bg-brand-pink-soft px-3.5 py-2.5 text-body-sm text-light-on-primary-container flex items-center gap-2">
                <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">lock</span>
                <span>Field Email terkunci wajib karena digunakan untuk mengirim notifikasi verifikasi &amp; penolakan.</span>
            </div>

            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant/40">
                <button id="btn-cancel-modal" type="button"
                    class="px-4 py-2 rounded-md text-light-on-surface-variant font-label text-label-md hover:bg-light-background">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-md bg-light-primary-container text-white font-label text-label-md hover:opacity-95">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check</span>
                    <span>Simpan Pertanyaan</span>
                </button>
            </div>
        </form>
    </div>
</div>
