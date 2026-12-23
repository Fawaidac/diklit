@php
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<!-- Bottom 2x2 Program Stats Cards -->
<section aria-label="Statistik Program Diklit" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
    <!-- Row 1, Col 1: Pendidikan (Soedik DB) -->
    <x-program-stat-card
        class="stagger-3"
        title="Pendidikan"
        :subtitle="$pendidikanStats['isLive'] ? 'Peserta didik klinik &amp; institusi mitra (DB soedik)' : 'Peserta didik klinik &amp; institusi mitra (Fallback)'"
        icon="school"
        detail-label="Lihat grafik pendidikan"
        detail-url="#pendidikan-charts"
        progress-label="Sebaran stase KSM / Lab"
        :progress-summary="$pendidikanStats['ksmCount'] . ' KSM aktif · ' . number_format($pendidikanStats['totalKsmPenempatan'], 0, ',', '.') . ' penempatan'"
    >
        <x-slot:badge>
            @if ($pendidikanStats['isLive'])
                <span data-design-text-token="label-md"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300 font-label text-label-md tabular-nums">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Live · soedik
                </span>
            @else
                <span data-design-text-token="label-md"
                    class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md tabular-nums">Fallback</span>
            @endif
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Mahasiswa Aktif</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ number_format($pendidikanStats['totalMahasiswaAktif'], 0, ',', '.') }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">mahasiswa</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Institusi Mitra</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $pendidikanStats['instCount'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">kampus</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full w-[88%] rounded-full bg-brand-pink" style="animation-delay: 320ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 1, Col 2: Penelitian (Real Data) -->
    <x-program-stat-card
        class="stagger-4"
        title="Penelitian"
        subtitle="Peneliti terverifikasi &amp; proses ({{ $periodLabel }})"
        icon="science"
        detail-label="Detail penelitian"
        :detail-url="$isAdmin ? route('penelitian.data') : null"
        progress-label="Status pendaftar penelitian"
        :progress-summary="$penelitianStats['activePercent'] . '% aktif · ' . $penelitianStats['completed'] . ' selesai · ' . $penelitianStats['pending'] . ' menunggu'"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface-variant font-label text-label-md tabular-nums">{{ $penelitianStats['active'] }}
                Aktif</span>
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Peneliti Aktif</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $penelitianStats['active'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">orang</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Selesai / Menunggu</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $penelitianStats['completed'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">selesai · {{ $penelitianStats['pending'] }} antre</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full rounded-full bg-brand-pink"
                    style="width: {{ $penelitianStats['activePercent'] }}%; animation-delay: 380ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 2, Col 1: Pelatihan (Real Data) -->
    <x-program-stat-card
        class="stagger-5"
        title="Pelatihan"
        subtitle="Peserta terverifikasi &amp; proses ({{ $periodLabel }})"
        icon="model_training"
        detail-label="Detail pelatihan"
        :detail-url="$isAdmin ? route('pelatihan.data') : null"
        progress-label="Okupansi kuota program dibuka"
        :progress-summary="$pelatihanStats['occupancyPercent'] . '% · ' . $pelatihanStats['completed'] . ' selesai · ' . $pelatihanStats['pending'] . ' menunggu'"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-light-primary-container text-white font-label text-label-md tabular-nums">
                <span class="w-2 h-2 rounded-full bg-white"></span>
                {{ $pelatihanStats['openPrograms'] }} Dibuka
            </span>
        </x-slot:badge>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div class="rounded-lg bg-brand-pink-soft p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Peserta Aktif</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $pelatihanStats['active'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">peserta</span>
                </div>
            </div>
            <div class="rounded-lg bg-light-surface-container-low p-gutter-md flex flex-col gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant">Program Pelatihan</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $pelatihanStats['totalPrograms'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">program</span>
                </div>
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full rounded-full bg-brand-pink"
                    style="width: {{ $pelatihanStats['occupancyPercent'] }}%; animation-delay: 440ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>

    <!-- Row 2, Col 2: Magang (Real Data) -->
    <x-program-stat-card
        class="stagger-6"
        title="Magang"
        subtitle="Peserta terverifikasi &amp; proses ({{ $periodLabel }})"
        icon="work_outline"
        detail-label="Detail magang"
        :detail-url="$isAdmin ? route('magang.data') : null"
        progress-label="Proporsi peserta aktif"
        :progress-summary="$magangStats['activePercent'] . '% · ' . $magangStats['completed'] . ' selesai · ' . $magangStats['pending'] . ' menunggu'"
    >
        <x-slot:badge>
            <span data-design-text-token="label-md"
                class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-pink-soft border border-brand-pink-tint text-light-on-primary-container font-label text-label-md tabular-nums">{{ $magangStats['activeUnits'] }}
                Unit Aktif</span>
        </x-slot:badge>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
            <div class="rounded-lg bg-brand-pink-soft p-gutter-md flex flex-col justify-center gap-1">
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-primary-container">Sedang Magang</span>
                <div class="flex items-baseline gap-1.5">
                    <span data-design-text-token="headline-lg"
                        class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $magangStats['active'] }}</span>
                    <span data-design-text-token="body-sm"
                        class="font-body text-body-sm text-light-on-surface-variant">orang aktif</span>
                </div>
            </div>

            <div class="rounded-lg bg-light-surface-container-low p-gutter-md flex flex-col justify-center gap-1.5">
                <div class="flex items-center justify-between gap-2 pb-1 border-b border-light-outline-variant/40">
                    <span class="font-body text-body-sm text-light-on-surface-variant">Mandiri / Mitra</span>
                    <span class="font-label text-label-md text-light-on-surface tabular-nums">
                        {{ $magangStats['activeMandiri'] }} / {{ $magangStats['activeMitra'] }}
                    </span>
                </div>
                @forelse ($magangStats['topLocations'] as $loc)
                    <div class="flex items-center justify-between gap-2">
                        <span data-design-text-token="body-sm"
                            class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $loc['location'] }}</span>
                        <span data-design-text-token="label-md"
                            class="font-label text-label-md text-light-on-surface tabular-nums shrink-0">{{ $loc['count'] }}</span>
                    </div>
                @empty
                    <span class="font-body text-body-sm text-light-on-surface-variant italic">
                        Belum ada peserta magang aktif pada periode ini.
                    </span>
                @endforelse
            </div>
        </div>

        <x-slot:progressBar>
            <div class="w-full h-2 rounded-full bg-light-surface-container-high overflow-hidden">
                <div class="animate-bar-x h-full rounded-full bg-brand-pink"
                    style="width: {{ $magangStats['activePercent'] }}%; animation-delay: 500ms;"></div>
            </div>
        </x-slot:progressBar>
    </x-program-stat-card>
</section>
