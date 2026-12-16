<!-- Utility Icons & User Profile -->
<div class="order-2 xl:order-3 flex items-center gap-gutter-xs shrink-0">
    <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
        type="button" aria-label="Search network"
        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
        <span class="material-symbols-outlined text-title-md">search</span>
    </button>

    <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
        type="button" aria-label="Notifications"
        class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
        <span class="material-symbols-outlined text-title-md">notifications</span>
        <span class="absolute top-2 right-2.5 w-2 h-2 rounded-full bg-brand-pink"></span>
    </button>

    <button id="btn-toggle-theme" data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
        type="button" aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ubah tema Light / Dark"
        class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
        <span id="icon-theme" class="material-symbols-outlined text-title-md">dark_mode</span>
    </button>

    <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
        type="button" aria-label="Settings"
        class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
        <span class="material-symbols-outlined text-title-md">settings</span>
    </button>

    @php
        $currentUser = auth()->user();
        $displayName = $currentUser?->name ?? 'Achmad Fawaid';
        $displayRole = $currentUser?->roleLabel() ?? 'Admin';
    @endphp

    <div class="relative" data-dropdown-group="">
        <button id="user-menu-btn" type="button" aria-haspopup="true" aria-expanded="false"
            class="inline-flex items-center gap-gutter-sm pl-1.5 pr-3 py-1 rounded-full bg-light-surface-container-lowest shadow-card transition-colors duration-state-change hover:bg-brand-pink-soft">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrB9q5GrYTKzad2CF5p-HzktnvMVvWZ3b7WcpBleqW6FFd1Og9uksDX7CtBxVckGTfa35fq5usP6uRlpBfM3eJg-izVUt7y0MrM6hMddeGCAnRCuJR9QTsDIzs9LP77fBB5G_JICfWHC4eN-2fjenJEmKJtjMiP4zCQWJ80h5j6w7_gwys3D3QbmbZ27pFppTDI0RMst6uBU4Yf-CP627RYk0aAuKoZiB3QzwQafhv1pY1YNewU_"
                alt="{{ $displayName }}" class="w-8 h-8 rounded-full object-cover shrink-0">
            <div class="hidden sm:flex flex-col text-left">
                <span data-design-text-token="label-md"
                    class="font-label text-label-md text-light-on-surface leading-tight">{{ $displayName }}</span>
                <span data-design-text-token="body-sm"
                    class="font-body text-body-sm text-light-on-surface-variant leading-tight">{{ $displayRole }}</span>
            </div>
            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">expand_more</span>
        </button>

        <div role="menu" aria-labelledby="user-menu-btn" hidden=""
            class="absolute right-0 top-full mt-2 w-52 rounded-lg bg-light-surface-container-lowest shadow-card-hover p-1.5 z-30 flex flex-col gap-1">
            @auth
                <div class="px-3 py-2 border-b border-light-outline-variant/40">
                    <p class="font-label text-label-md text-light-on-surface truncate">{{ $displayName }}</p>
                    <p class="font-mono text-body-sm text-light-on-surface-variant truncate">{{ '@' . $currentUser->username }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" role="menuitem"
                        class="w-full flex items-center gap-gutter-sm px-3 py-2 rounded text-light-error font-label text-label-md hover:bg-light-error-container/50 transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" role="menuitem"
                    class="flex items-center gap-gutter-sm px-3 py-2 rounded bg-light-surface-container-lowest text-light-on-surface font-label text-label-md hover:bg-brand-pink-soft hover:text-light-primary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>Masuk / Login</span>
                </a>
            @endauth
        </div>
    </div>
</div>
