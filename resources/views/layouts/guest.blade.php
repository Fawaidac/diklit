<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="bg-light-background text-light-on-surface font-body antialiased">
    <div class="relative min-h-screen w-full overflow-hidden bg-light-background flex items-center justify-center p-gutter-md sm:p-gutter-lg">
        <!-- Soft Ambient Pink Glow -->
        <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -top-36 -left-36 h-[460px] w-[460px] rounded-full bg-brand-pink/15 blur-3xl dark:bg-brand-pink/10"></div>
            <div class="absolute -bottom-40 -right-32 h-[500px] w-[500px] rounded-full bg-brand-pink/15 blur-3xl dark:bg-brand-pink/10"></div>
        </div>

        <!-- Floating Theme Toggle -->
        <button id="btn-toggle-theme" type="button" aria-label="Ganti ke mode gelap" aria-pressed="false" title="Ubah tema Light / Dark"
            class="fixed top-5 right-5 z-30 inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-lowest shadow-card text-light-on-surface transition-colors duration-state-change hover:bg-brand-pink-soft hover:text-light-primary">
            <span id="icon-theme" class="material-symbols-outlined text-title-md">dark_mode</span>
        </button>

        <main class="relative z-10 w-full max-w-[1040px]">
            @yield('content')
        </main>
    </div>

    @include('partials.scripts')
    @stack('scripts')
</body>

</html>
