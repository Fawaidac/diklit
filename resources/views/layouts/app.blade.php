<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
</head>

<body class="bg-light-surface-container-lowest text-light-on-surface font-body antialiased">

    <div class="min-h-[1024px] w-full bg-light-surface-container-lowest" data-stitch-vh="min-h-[1024px]===min-h-screen">
        <div class="max-w-[1360px] mx-auto px-gutter-md md:px-gutter-lg py-gutter-lg flex flex-col gap-gutter-lg">
            @include('partials.header')

            @hasSection('page-header')
                <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md pt-gutter-xs">
                    @yield('page-header')
                </section>
            @endif

            @yield('content')
        </div>
    </div>

    @include('partials.scripts')
    @stack('scripts')
</body>

</html>
