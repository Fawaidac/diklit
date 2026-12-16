@php
    $dropdownMenus = [
        [
            'id' => 'nav-pelatihan',
            'label' => 'Pelatihan',
            'active' => request()->routeIs('pelatihan.*'),
            'items' => [
                ['label' => 'Pendaftaran', 'icon' => 'app_registration', 'href' => '#pelatihan-pendaftaran'],
                ['label' => 'Data', 'icon' => 'table_chart', 'href' => '#pelatihan-data'],
            ],
        ],
        [
            'id' => 'nav-magang',
            'label' => 'Magang',
            'active' => request()->routeIs('magang.*'),
            'items' => [
                ['label' => 'Pendaftaran', 'icon' => 'app_registration', 'href' => '#magang-pendaftaran'],
                ['label' => 'Data', 'icon' => 'table_chart', 'href' => '#magang-data'],
            ],
        ],
        [
            'id' => 'nav-penelitian',
            'label' => 'Penelitian',
            'active' => request()->routeIs('penelitian.*'),
            'items' => [
                ['label' => 'Pendaftaran', 'icon' => 'app_registration', 'href' => '#penelitian-pendaftaran'],
                ['label' => 'Data', 'icon' => 'table_chart', 'href' => '#penelitian-data'],
            ],
        ],
    ];

    $isDashboard = request()->routeIs('dashboard');
    $isReport = request()->routeIs('report.*');

    $activeTabClasses = 'bg-light-primary-container text-light-on-primary-container';
    $inactiveTabClasses = 'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:bg-brand-pink-soft hover:text-light-on-surface';
@endphp

<!-- Primary Navigation Pills -->
<nav aria-label="Primary navigation" class="order-3 xl:order-2 w-full xl:w-auto">
    <div data-component-id="tabs-with-icon" data-component-type="tabs" data-component-variant="with-icon">
        <div role="tablist" aria-label="Dashboard views" class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('dashboard') }}" role="tab" id="nav-dashboard"
                aria-selected="{{ $isDashboard ? 'true' : 'false' }}"
                tabindex="{{ $isDashboard ? '0' : '-1' }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full {{ $isDashboard ? $activeTabClasses : $inactiveTabClasses }} font-label text-label-md transition-colors duration-state-change ease-state-change shrink-0">
                <span data-design-text-token="label-md">Dashboard</span>
            </a>

            @foreach ($dropdownMenus as $menu)
                <x-nav-dropdown
                    :id="$menu['id']"
                    :label="$menu['label']"
                    :items="$menu['items']"
                    :active="$menu['active']"
                />
            @endforeach

            <a href="#report" role="tab" id="nav-report"
                aria-selected="{{ $isReport ? 'true' : 'false' }}"
                tabindex="{{ $isReport ? '0' : '-1' }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full {{ $isReport ? $activeTabClasses : $inactiveTabClasses }} font-label text-label-md transition-colors duration-state-change ease-state-change shrink-0">
                <span data-design-text-token="label-md">Report</span>
            </a>
        </div>
    </div>
</nav>
