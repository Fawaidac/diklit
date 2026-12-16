<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Diklit — RSD dr. Soebandi Jember')</title>

@include('partials.tailwind-config')

<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Spline+Sans+Mono:wght@500&amp;display=swap"
    rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
    rel="stylesheet">

<style>
    .material-symbols-outlined,
    .material-symbols-rounded,
    .material-symbols-sharp,
    .material-icons {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
    }

    [hidden] {
        display: none !important;
    }

    .bar-hatched-pink {
        background-image: repeating-linear-gradient(-45deg,
                #F37F94,
                #F37F94 4px,
                #FFECEE 4px,
                #FFECEE 7px);
    }

    .bar-hatched-neutral {
        background-image: repeating-linear-gradient(-45deg,
                #E1EAEC,
                #E1EAEC 4px,
                #FFFFFF 4px,
                #FFFFFF 7px);
    }

    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(14px) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes fadeSlideDown {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes dropdownEnter {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes growBarY {
        from {
            opacity: 0.25;
            transform: scaleY(0);
        }
        to {
            opacity: 1;
            transform: scaleY(1);
        }
    }

    @keyframes growBarX {
        from {
            transform: scaleX(0);
        }
        to {
            transform: scaleX(1);
        }
    }

    @keyframes donutDraw {
        from {
            stroke-dasharray: 0 var(--dash-circ, 603.2);
            opacity: 0.35;
        }
        to {
            stroke-dasharray: var(--dash-target) var(--dash-circ, 603.2);
            opacity: 1;
        }
    }

    @keyframes valueSwap {
        from {
            opacity: 0.35;
            transform: translateY(3px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-enter {
        animation: fadeSlideUp 460ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .animate-enter-header {
        animation: fadeSlideDown 380ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .animate-bar-y {
        transform-origin: bottom;
        animation: growBarY 520ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .animate-bar-x {
        transform-origin: left;
        animation: growBarX 620ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .animate-donut-arc {
        animation: donutDraw 720ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .animate-value-swap {
        animation: valueSwap 220ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    [role="menu"]:not([hidden]) {
        transform-origin: top left;
        animation: dropdownEnter 180ms cubic-bezier(0.2, 0, 0, 1) both;
    }

    .stagger-1 { animation-delay: 50ms; }
    .stagger-2 { animation-delay: 110ms; }
    .stagger-3 { animation-delay: 170ms; }
    .stagger-4 { animation-delay: 230ms; }
    .stagger-5 { animation-delay: 290ms; }
    .stagger-6 { animation-delay: 350ms; }

    @media (prefers-reduced-motion: reduce) {
        .animate-enter,
        .animate-enter-header,
        .animate-bar-y,
        .animate-bar-x,
        .animate-donut-arc,
        .animate-value-swap,
        [role="menu"]:not([hidden]) {
            animation: none !important;
            transition: none !important;
        }
    }
</style>

@stack('styles')
