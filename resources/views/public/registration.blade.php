@extends('layouts.guest')

@section('title', 'Form Pendaftaran ' . $moduleName . ' — Diklit RSD dr. Soebandi Jember')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <section class="animate-enter rounded-xl bg-light-surface-container-lowest shadow-card-hover overflow-hidden">
            <!-- Top Brand Banner -->
            <header class="p-6 sm:p-8 text-white bg-gradient-to-br from-[#8A2440] via-[#AC3F5B] to-[#D4637F] dark:from-[#4C1223] dark:via-[#6F1E35] dark:to-[#993350] flex flex-col gap-4">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-white p-1.5 shadow-card flex items-center justify-center shrink-0">
                            <img src="{{ asset('newsoebandi.png') }}" alt="Logo RSD dr. Soebandi"
                                class="w-full h-full object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="font-title text-title-md text-white leading-tight">Bidang Diklit</span>
                            <span class="font-body text-body-sm text-white/80 leading-tight">RSD dr. Soebandi Jember</span>
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 font-label text-label-sm text-white">
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">{{ $moduleIcon }}</span>
                        <span>Form Publik</span>
                    </span>
                </div>

                <div class="flex flex-col gap-1.5 pt-1">
                    <h1 class="font-display text-headline-md sm:text-headline-lg text-white text-balance">
                        Pendaftaran {{ $moduleName }}
                    </h1>
                    <p class="font-body text-body-md text-white/85">
                        {{ $moduleDescription }}
                    </p>
                </div>

                @if (in_array($module, [\App\Models\FormQuestion::MODULE_MAGANG_MANDIRI, \App\Models\FormQuestion::MODULE_MAGANG_MITRA], true))
                    <nav aria-label="Pilih jalur magang" class="pt-1 flex flex-wrap items-center gap-2">
                        <a href="{{ route('public.magang_mandiri.form') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md font-label text-label-md transition-colors {{ $module === \App\Models\FormQuestion::MODULE_MAGANG_MANDIRI ? 'bg-white text-light-primary shadow-sm' : 'bg-white/15 text-white hover:bg-white/25' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">person_add</span>
                            <span>Magang Mandiri</span>
                        </a>
                        <a href="{{ route('public.magang_mitra.form') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-md font-label text-label-md transition-colors {{ $module === \App\Models\FormQuestion::MODULE_MAGANG_MITRA ? 'bg-white text-light-primary shadow-sm' : 'bg-white/15 text-white hover:bg-white/25' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">handshake</span>
                            <span>Magang Mitra</span>
                        </a>
                    </nav>
                @endif
            </header>

            <div class="p-6 sm:p-8">
                @if (session('registration_success'))
                    @php
                        $receipt = session('registration_success');
                    @endphp
                    <div class="py-6 text-center flex flex-col items-center gap-gutter-md">
                        <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[36px]" aria-hidden="true">check_circle</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h2 class="font-display text-headline-md text-light-on-surface">Pendaftaran Berhasil Dikirim</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                Terima kasih, <strong class="text-light-on-surface">{{ $receipt['name'] }}</strong>. Data pendaftaran {{ strtolower($receipt['module']) }} Anda telah kami terima.
                            </p>
                        </div>

                        <div class="w-full max-w-sm rounded-xl bg-light-background p-4 flex flex-col gap-1">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Kode Registrasi Anda</span>
                            <span class="font-mono text-title-lg text-light-primary font-semibold tracking-wide">{{ $receipt['code'] }}</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Simpan kode ini sebagai bukti pendaftaran.</span>
                        </div>

                        <a href="{{ route('public.' . $module . '.form') }}"
                            class="mt-2 inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-light-primary-container text-white font-label text-label-md shadow-card hover:opacity-95">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                            <span>Isi Pendaftaran Baru</span>
                        </a>
                    </div>
                @else
                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-lg bg-light-error-container px-4 py-3 text-light-on-error-container flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-title-md shrink-0 mt-0.5" aria-hidden="true">error</span>
                            <div class="flex flex-col gap-0.5 font-body text-body-sm">
                                <strong class="font-label">Periksa kembali isian formulir Anda:</strong>
                                @foreach ($errors->all() as $error)
                                    <span>&bull; {{ $error }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ $submitRoute }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                        @csrf

                        @foreach ($questions as $index => $q)
                            @php
                                $qKey = $q['id'];
                                $fieldName = "answers[$qKey]";
                                $errorKey = "answers.$qKey";
                                $oldVal = old($errorKey);
                                $isRequired = ! empty($q['required']);
                            @endphp

                            <div class="flex flex-col gap-1.5">
                                <label for="field-{{ $qKey }}" class="font-label text-label-md text-light-on-surface">
                                    <span class="text-light-primary mr-1">{{ $index + 1 }}.</span>
                                    {{ $q['label'] }}
                                    @if ($isRequired)
                                        <span class="text-light-error">*</span>
                                    @else
                                        <span class="font-normal text-body-sm text-light-on-surface-variant">(Opsional)</span>
                                    @endif
                                </label>

                                @if ($q['type'] === 'date' || in_array($q['subtype'] ?? '', ['date', 'daterange'], true))
                                    @if (($q['subtype'] ?? 'date') === 'daterange')
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div class="flex flex-col gap-1">
                                                <span class="text-body-sm text-light-on-surface-variant">Tanggal Mulai</span>
                                                <input id="field-{{ $qKey }}" type="date" name="{{ $fieldName }}[start]"
                                                    value="{{ old("$errorKey.start") }}" {{ $isRequired ? 'required' : '' }}
                                                    class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <span class="text-body-sm text-light-on-surface-variant">Tanggal Selesai</span>
                                                <input type="date" name="{{ $fieldName }}[end]"
                                                    value="{{ old("$errorKey.end") }}" {{ $isRequired ? 'required' : '' }}
                                                    class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                                            </div>
                                        </div>
                                    @else
                                        <input id="field-{{ $qKey }}" type="date" name="{{ $fieldName }}"
                                            value="{{ is_string($oldVal) ? $oldVal : '' }}"
                                            {{ $isRequired ? 'required' : '' }}
                                            class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                                    @endif
                                @elseif ($q['type'] === 'freetext')
                                    @if (($q['subtype'] ?? 'text') === 'textarea')
                                        <textarea id="field-{{ $qKey }}" name="{{ $fieldName }}" rows="3"
                                            {{ $isRequired ? 'required' : '' }}
                                            placeholder="{{ $q['placeholder'] ?? 'Tulis jawaban...' }}"
                                            class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">{{ is_string($oldVal) ? $oldVal : '' }}</textarea>
                                    @else
                                        @php
                                            $htmlType = in_array($q['subtype'] ?? 'text', ['tel', 'email', 'number'], true) ? $q['subtype'] : 'text';
                                        @endphp
                                        <input id="field-{{ $qKey }}" type="{{ $htmlType }}" name="{{ $fieldName }}"
                                            value="{{ is_string($oldVal) ? $oldVal : '' }}"
                                            {{ $isRequired ? 'required' : '' }}
                                            placeholder="{{ $q['placeholder'] ?? 'Tulis jawaban...' }}"
                                            class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink">
                                    @endif
                                @elseif ($q['type'] === 'option')
                                    @if (($q['subtype'] ?? 'select') === 'radio')
                                        <div class="flex flex-col gap-2">
                                            @foreach ($q['options'] ?? [] as $opt)
                                                <label class="flex items-center gap-2.5 rounded-lg bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface cursor-pointer hover:bg-brand-pink-soft/70 transition-colors">
                                                    <input type="radio" name="{{ $fieldName }}" value="{{ $opt }}"
                                                        {{ $oldVal === $opt ? 'checked' : '' }}
                                                        {{ $isRequired ? 'required' : '' }}
                                                        class="text-light-primary focus:ring-brand-pink">
                                                    <span>{{ $opt }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @else
                                        @php
                                            $optionsList = $q['options'] ?? [];
                                            $noOptionsAvailable = empty($optionsList);
                                        @endphp
                                        <select id="field-{{ $qKey }}" name="{{ $fieldName }}" {{ $isRequired ? 'required' : '' }} {{ $noOptionsAvailable ? 'disabled' : '' }}
                                            class="w-full rounded-lg border border-light-outline-variant/60 bg-light-background/80 px-3.5 py-2.5 text-body-md text-light-on-surface focus:bg-light-surface-container-lowest focus:border-brand-pink focus:ring-brand-pink disabled:opacity-60">
                                            @if ($noOptionsAvailable)
                                                <option value="">-- Belum ada pilihan yang dibuka pada periode saat ini --</option>
                                            @else
                                                <option value="">{{ ! empty($q['placeholder']) ? $q['placeholder'] : '-- Pilih salah satu --' }}</option>
                                                @foreach ($optionsList as $opt)
                                                    <option value="{{ $opt }}" {{ $oldVal === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @if ($noOptionsAvailable)
                                            <span class="font-body text-body-sm text-light-primary">
                                                Saat ini tidak ada program yang sedang dalam periode pendaftaran aktif.
                                            </span>
                                        @endif
                                    @endif
                                @elseif ($q['type'] === 'file')
                                    @php
                                        $maxMb = min(2, max(1, (int) ($q['maxSizeMb'] ?? 2)));
                                    @endphp
                                    <label for="field-{{ $qKey }}"
                                        class="flex flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed border-brand-pink-tint bg-light-background/80 px-4 py-5 text-center cursor-pointer hover:bg-brand-pink-soft/50 hover:border-brand-pink transition-colors">
                                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">cloud_upload</span>
                                        <span data-file-label="{{ $qKey }}" class="font-label text-label-md text-light-on-surface">
                                            {{ ! empty($q['placeholder']) ? $q['placeholder'] : 'Pilih file untuk diunggah' }}
                                        </span>
                                        <span class="text-body-sm text-light-on-surface-variant">
                                            {{ ! empty($q['accept']) ? $q['accept'] : '.jpg,.jpeg,.png,.pdf' }} &middot; Maks. {{ $maxMb }} MB (gambar otomatis dikompres ~50%)
                                        </span>
                                        <input id="field-{{ $qKey }}" type="file" name="{{ $fieldName }}"
                                            accept="{{ ! empty($q['accept']) ? $q['accept'] : '.jpg,.jpeg,.png,.pdf' }}"
                                            {{ $isRequired ? 'required' : '' }}
                                            data-file-input="{{ $qKey }}"
                                            data-max-mb="{{ $maxMb }}"
                                            data-default-label="{{ ! empty($q['placeholder']) ? $q['placeholder'] : 'Pilih file untuk diunggah' }}"
                                            class="sr-only">
                                    </label>
                                    <div data-file-preview="{{ $qKey }}" hidden="" class="mt-1 rounded-lg bg-light-background p-2.5 flex items-center gap-3">
                                        <img data-file-thumb="{{ $qKey }}" src="" alt="Pratinjau berkas" hidden="" class="w-12 h-12 rounded-md object-cover shrink-0">
                                        <div class="flex flex-col min-w-0 flex-1">
                                            <span data-file-name="{{ $qKey }}" class="font-label text-label-sm text-light-on-surface truncate"></span>
                                            <span data-file-meta="{{ $qKey }}" class="font-body text-body-sm text-emerald-600 dark:text-emerald-400"></span>
                                        </div>
                                    </div>
                                    <span data-file-error="{{ $qKey }}" hidden="" class="font-body text-body-sm text-light-error"></span>
                                @endif

                                @error($errorKey)
                                    <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach

                        <div class="pt-4 border-t border-light-outline-variant/40 flex flex-wrap items-center justify-between gap-3">
                            <span class="font-body text-body-sm text-light-on-surface-variant">
                                Tanda <span class="text-light-error">*</span> wajib diisi
                            </span>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-gradient-to-r from-[#8A2440] via-[#AC3F5B] to-[#D4637F] text-white font-label text-label-lg shadow-card transition-all duration-state-change hover:opacity-95 active:scale-[0.99]">
                                <span>Kirim Pendaftaran</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            function formatFileSize(bytes) {
                if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
                return Math.max(1, Math.round(bytes / 1024)) + ' KB';
            }

            document.querySelectorAll('input[data-file-input]').forEach(function (input) {
                input.addEventListener('change', function () {
                    const key = input.getAttribute('data-file-input');
                    const maxMb = parseFloat(input.getAttribute('data-max-mb') || '2');
                    const maxBytes = maxMb * 1024 * 1024;
                    const defaultLabel = input.getAttribute('data-default-label') || 'Pilih file untuk diunggah';

                    const labelEl = document.querySelector('[data-file-label="' + key + '"]');
                    const previewBox = document.querySelector('[data-file-preview="' + key + '"]');
                    const thumbEl = document.querySelector('[data-file-thumb="' + key + '"]');
                    const nameEl = document.querySelector('[data-file-name="' + key + '"]');
                    const metaEl = document.querySelector('[data-file-meta="' + key + '"]');
                    const errorEl = document.querySelector('[data-file-error="' + key + '"]');

                    if (errorEl) {
                        errorEl.hidden = true;
                        errorEl.textContent = '';
                    }

                    if (!input.files || input.files.length === 0) {
                        if (labelEl) labelEl.textContent = defaultLabel;
                        if (previewBox) previewBox.hidden = true;
                        return;
                    }

                    const file = input.files[0];

                    if (file.size > maxBytes) {
                        input.value = '';
                        if (labelEl) labelEl.textContent = defaultLabel;
                        if (previewBox) previewBox.hidden = true;
                        if (errorEl) {
                            errorEl.textContent = 'Ukuran file "' + file.name + '" (' + formatFileSize(file.size) + ') melebihi batas maksimal ' + maxMb + ' MB.';
                            errorEl.hidden = false;
                        }
                        return;
                    }

                    if (labelEl) labelEl.textContent = file.name;
                    if (previewBox) previewBox.hidden = false;
                    if (nameEl) nameEl.textContent = file.name;

                    const isImage = file.type && file.type.startsWith('image/');
                    if (metaEl) {
                        metaEl.textContent = formatFileSize(file.size) + (isImage ? ' · Siap dikompres ~50% saat dikirim' : ' · Siap diunggah');
                    }

                    if (thumbEl) {
                        if (isImage) {
                            const objectUrl = URL.createObjectURL(file);
                            thumbEl.src = objectUrl;
                            thumbEl.hidden = false;
                            thumbEl.onload = function () { URL.revokeObjectURL(objectUrl); };
                        } else {
                            thumbEl.hidden = true;
                            thumbEl.removeAttribute('src');
                        }
                    }
                });
            });
        })();
    </script>
@endpush
