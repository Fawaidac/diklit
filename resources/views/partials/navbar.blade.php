@php
    $dropdownMenus = [
        [
            'id' => 'nav-pelatihan',
            'label' => 'Pelatihan',
            'icon' => 'model_training',
            'active' => request()->routeIs('pelatihan.*'),
            'items' => [
                [
                    'label' => 'Pendaftaran',
                    'icon' => 'app_registration',
                    'href' => route('pelatihan.pendaftaran'),
                    'active' => request()->routeIs('pelatihan.pendaftaran'),
                ],
                [
                    'label' => 'Data',
                    'icon' => 'table_chart',
                    'href' => route('pelatihan.data'),
                    'active' => request()->routeIs('pelatihan.data'),
                ],
            ],
        ],
        [
            'id' => 'nav-magang',
            'label' => 'Magang',
            'icon' => 'work_outline',
            'active' => request()->routeIs('magang.*'),
            'items' => [
                [
                    'label' => 'Pendaftaran',
                    'icon' => 'app_registration',
                    'href' => route('magang.pendaftaran'),
                    'active' => request()->routeIs('magang.pendaftaran'),
                ],
                [
                    'label' => 'Data',
                    'icon' => 'table_chart',
                    'href' => route('magang.data'),
                    'active' => request()->routeIs('magang.data'),
                ],
            ],
        ],
        [
            'id' => 'nav-penelitian',
            'label' => 'Penelitian',
            'icon' => 'science',
            'active' => request()->routeIs('penelitian.*'),
            'items' => [
                [
                    'label' => 'Pendaftaran',
                    'icon' => 'app_registration',
                    'href' => route('penelitian.pendaftaran'),
                    'active' => request()->routeIs('penelitian.pendaftaran'),
                ],
                [
                    'label' => 'Data',
                    'icon' => 'table_chart',
                    'href' => route('penelitian.data'),
                    'active' => request()->routeIs('penelitian.data'),
                ],
            ],
        ],
    ];

    $isDashboard = request()->routeIs('dashboard');
    $isReport = request()->routeIs('report.*');
    $isAdmin = auth()->user()?->isAdmin() ?? false;

    $activeTabClasses = 'bg-light-primary-container text-white shadow-card';
    $inactiveTabClasses = 'bg-light-surface-container-lowest text-light-on-surface-variant shadow-card hover:bg-brand-pink-soft hover:text-light-primary';
@endphp

<!-- Primary Navigation Pills -->
<nav aria-label="Primary navigation" class="order-3 xl:order-2 w-full xl:w-auto">
    <div data-component-id="tabs-with-icon" data-component-type="tabs" data-component-variant="with-icon">
        <div role="tablist" aria-label="Dashboard views" class="flex flex-wrap items-center gap-2">
            <a href="{{ route('dashboard') }}" role="tab" id="nav-dashboard"
                aria-selected="{{ $isDashboard ? 'true' : 'false' }}"
                tabindex="{{ $isDashboard ? '0' : '-1' }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full {{ $isDashboard ? $activeTabClasses : $inactiveTabClasses }} font-label text-label-lg transition-all duration-state-change ease-state-change shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                <span data-design-text-token="label-lg">Dashboard</span>
            </a>

            @if ($isAdmin)
                @foreach ($dropdownMenus as $menu)
                    <x-nav-dropdown
                        :id="$menu['id']"
                        :label="$menu['label']"
                        :icon="$menu['icon']"
                        :items="$menu['items']"
                        :active="$menu['active']"
                    />
                @endforeach
            @endif

            <!-- <a href="#report" role="tab" id="nav-report"
                aria-selected="{{ $isReport ? 'true' : 'false' }}"
                tabindex="{{ $isReport ? '0' : '-1' }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full {{ $isReport ? $activeTabClasses : $inactiveTabClasses }} font-label text-label-lg transition-all duration-state-change ease-state-change shrink-0">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">bar_chart</span>
                <span data-design-text-token="label-lg">Report</span>
            </a> -->
        </div>
    </div>
</nav>
