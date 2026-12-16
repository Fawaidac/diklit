<!-- Top Navigation Shell -->
<header class="animate-enter-header relative z-30 flex flex-wrap items-center justify-between gap-gutter-md">
    <!-- Brand -->
    <a href="{{ route('dashboard') }}" class="flex items-center gap-gutter-sm">
        <div
            class="w-10 h-10 rounded-full bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-lg"
                style="font-variation-settings: 'FILL' 1;">bolt</span>
        </div>
        <div class="flex flex-col">
            <span data-design-text-token="title-md"
                class="font-title text-title-md text-light-on-surface leading-tight">Diklit</span>
            <span data-design-text-token="body-sm"
                class="font-body text-body-sm text-light-on-surface-variant leading-tight">RSD dr. Soebandi
                Jember</span>
        </div>
    </a>

    @include('partials.navbar')
    @include('partials.user-menu')
</header>
