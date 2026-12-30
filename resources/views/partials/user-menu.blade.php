<!-- Utility Icons & User Profile -->
<div class="order-2 xl:order-3 flex items-center gap-gutter-xs shrink-0">
    <!-- Color Theme Switcher (Pink / Hijau / Burgundy) -->
    <div class="relative" data-dropdown-group="">
        <button id="btn-color-theme" data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
            type="button" aria-haspopup="true" aria-expanded="false" aria-label="Pilih warna tema" title="Pilih warna tema"
            class="relative inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">palette</span>
            <span id="color-theme-dot" aria-hidden="true"
                class="absolute bottom-1.5 right-1.5 w-2.5 h-2.5 rounded-full border border-light-surface-container-lowest bg-brand-pink"></span>
        </button>

        <div role="menu" aria-labelledby="btn-color-theme" hidden=""
            class="absolute right-0 top-full mt-2 w-56 rounded-lg bg-light-surface-container-lowest shadow-card-hover p-1.5 z-30 flex flex-col gap-1 border border-light-outline-variant/40">
            <div class="px-2.5 py-1.5 border-b border-light-outline-variant/40">
                <p class="font-label text-label-sm text-light-on-surface-variant">Warna Tema</p>
            </div>
            <button type="button" role="menuitemradio" aria-checked="true" data-color-theme-option="pink"
                class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-md text-left hover:bg-brand-pink-soft transition-colors duration-state-change">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center shrink-0" aria-hidden="true">
                        <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: #F37F94;"></span>
                        <span class="w-4 h-4 rounded-full border border-black/10 -ml-1.5" style="background-color: #FBF2EC;"></span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-light-on-surface leading-tight">Pink</span>
                        <span class="font-body text-[11px] text-light-on-surface-variant leading-tight truncate">Pink &amp; Champagne Peach</span>
                    </span>
                </span>
                <span data-theme-check class="material-symbols-outlined text-[18px] text-light-primary shrink-0">check</span>
            </button>

            <button type="button" role="menuitemradio" aria-checked="false" data-color-theme-option="green"
                class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-md text-left hover:bg-brand-pink-soft transition-colors duration-state-change">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center shrink-0" aria-hidden="true">
                        <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: #16A34A;"></span>
                        <span class="w-4 h-4 rounded-full border border-black/10 -ml-1.5" style="background-color: #F4F6F1;"></span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-light-on-surface leading-tight">Hijau</span>
                        <span class="font-body text-[11px] text-light-on-surface-variant leading-tight truncate">Emerald &amp; Soft Sage</span>
                    </span>
                </span>
                <span data-theme-check class="material-symbols-outlined text-[18px] text-light-primary shrink-0 hidden">check</span>
            </button>

            <button type="button" role="menuitemradio" aria-checked="false" data-color-theme-option="burgundy"
                class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-md text-left hover:bg-brand-pink-soft transition-colors duration-state-change">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center shrink-0" aria-hidden="true">
                        <span class="w-4 h-4 rounded-full border border-black/10" style="background-color: #8D2B42;"></span>
                        <span class="w-4 h-4 rounded-full border border-black/10 -ml-1.5" style="background-color: #F9F4EC;"></span>
                    </span>
                    <span class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-light-on-surface leading-tight">Burgundy</span>
                        <span class="font-body text-[11px] text-light-on-surface-variant leading-tight truncate">Burgundy &amp; Cream</span>
                    </span>
                </span>
                <span data-theme-check class="material-symbols-outlined text-[18px] text-light-primary shrink-0 hidden">check</span>
            </button>
        </div>
    </div>

    <button id="btn-toggle-theme" data-component-id="button-icon" data-component-type="button" data-component-variant="icon"
        type="button" aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ubah tema Light / Dark"
        class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-brand-pink-soft hover:text-light-primary">
        <span id="icon-theme" class="material-symbols-outlined text-title-md">dark_mode</span>
    </button>

    @php
        $currentUser = auth()->user();
        $displayName = $currentUser?->name ?? 'Achmad Fawaid';
        $displayRole = $currentUser?->roleLabel() ?? 'Admin';
    @endphp

    <div class="relative" data-dropdown-group="">
        <button id="user-menu-btn" type="button" aria-haspopup="true" aria-expanded="false"
            class="inline-flex items-center gap-gutter-sm pl-1.5 pr-3 py-1 rounded-md bg-light-surface-container-lowest shadow-card transition-colors duration-state-change hover:bg-brand-pink-soft">
            <span aria-hidden="true"
                class="w-8 h-8 rounded-full bg-brand-pink-soft text-light-primary inline-flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">person</span>
            </span>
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
