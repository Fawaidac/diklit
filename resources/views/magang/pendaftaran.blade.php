@extends('partials.form-builder.page')

@section('before-builder')
    <div aria-label="Pilih Jalur Form Magang"
        class="animate-enter stagger-1 rounded-xl bg-light-surface-container-lowest p-4 shadow-card flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2 p-1 rounded-lg bg-light-surface-container-low border border-light-outline-variant/60">
            <a href="{{ route('magang.pendaftaran', ['tab' => 'mandiri']) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md font-label text-label-md transition-colors {{ ($activeTab ?? 'mandiri') === 'mandiri' ? 'bg-light-primary-container text-white shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                <span>Magang Mandiri</span>
            </a>
            <a href="{{ route('magang.pendaftaran', ['tab' => 'mitra']) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md font-label text-label-md transition-colors {{ ($activeTab ?? 'mandiri') === 'mitra' ? 'bg-light-primary-container text-white shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">handshake</span>
                <span>Magang Mitra</span>
            </a>
        </div>

        <a href="{{ $publicFormUrl }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-light-outline-variant/70 bg-light-surface-container-lowest font-label text-body-sm text-light-on-surface hover:bg-brand-pink-soft hover:text-light-primary transition-colors">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
            <span>Buka Form Publik {{ $moduleName }}</span>
        </a>
    </div>
@endsection
