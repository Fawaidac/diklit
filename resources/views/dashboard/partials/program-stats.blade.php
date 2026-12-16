<!-- Bottom 2x2 Program Stats Cards -->
<section aria-label="Statistik Program Diklat" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
    <!-- Row 1, Col 1: Pendidikan -->
    <x-program-stat-card
        class="stagger-3"
        title="Pendidikan"
        subtitle="Peserta didik klinik &amp; institusi mitra"
        icon="school"
        detail-label="Detail pendidikan"
        progress-label="Kapasitas rotasi klinik terisi"
        progress-summary="84% · 640 / 760"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md tabular-nums">+12.4%</span>
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft border border-brand-pink-tint p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Jumlah Peserta</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">640</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">peserta</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Jumlah Institusi</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">18</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">kampus</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full w-[84%] rounded-full bg-brand-pink" style="animation-delay: 320ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 1, Col 2: Penelitian -->
    <x-program-stat-card
        class="stagger-4"
        title="Penelitian"
        subtitle="Riset klinik, etik &amp; publikasi aktif"
        icon="science"
        detail-label="Detail penelitian"
        progress-label="Lolos kaji etik (KEPK)"
        progress-summary="63% · 24 aktif · 14 selesai"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant font-label text-label-md tabular-nums">24
                Berjalan</span>
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft border border-brand-pink-tint p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Jumlah Penelitian</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">38</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">judul</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Jumlah Peneliti</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">94</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">orang</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden flex gap-0.5">
                <div class="animate-bar-x h-full w-[63%] rounded-full bg-brand-pink" style="animation-delay: 380ms;"></div>
                <div class="animate-bar-x h-full w-[37%] rounded-full bg-brand-pink-tint" style="animation-delay: 440ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 2, Col 1: Pelatihan -->
    <x-program-stat-card
        class="stagger-5"
        title="Pelatihan"
        subtitle="Workshop kompetensi &amp; sertifikasi SDM"
        icon="model_training"
        detail-label="Detail pelatihan"
        progress-label="Realisasi kurikulum tahunan"
        progress-summary="86% · BTCLS, K3RS &amp; Mutu"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-md tabular-nums">
                <span class="w-2 h-2 rounded-full bg-light-on-primary-container"></span>
                Live
            </span>
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft border border-brand-pink-tint p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Sedang Berjalan</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">6</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">kelas aktif</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Total Pelatihan</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">42</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">program</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full w-[86%] rounded-full bg-brand-pink" style="animation-delay: 440ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 2, Col 2: Magang -->
    <x-program-stat-card
        class="stagger-6"
        title="Magang"
        subtitle="Peserta praktik kerja &amp; orientasi unit"
        icon="work_outline"
        detail-label="Detail magang"
        progress-label="Okupansi kuota magang"
        progress-summary="88% · Periode Des 2026"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md tabular-nums">8
                Unit Aktif</span>
        </x-slot:badge>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
            <div class="rounded-lg bg-brand-pink-soft border border-brand-pink-tint p-gutter-md flex flex-col justify-center gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Sedang Magang</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">112</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">orang aktif</span>
                </div>
            </div>

            <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col justify-between gap-1.5">
                <div class="flex items-center justify-between">
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">IGD &amp; Intensif</span>
                    <span data-design-text-token="label-md"
                        class="font-label text-label-md text-light-on-surface tabular-nums">28</span>
                </div>
                <div class="flex items-center justify-between">
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">Rawat Inap</span>
                    <span data-design-text-token="label-md"
                        class="font-label text-label-md text-light-on-surface tabular-nums">46</span>
                </div>
                <div class="flex items-center justify-between">
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">Lab &amp; Farmasi</span>
                    <span data-design-text-token="label-md"
                        class="font-label text-label-md text-light-on-surface tabular-nums">38</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full w-[88%] rounded-full bg-brand-pink" style="animation-delay: 500ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>
</section>
