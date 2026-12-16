<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Diklit — RSD dr. Soebandi Jember')</title>

<script>
    (function () {
        try {
            const saved = localStorage.getItem('diklit_theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    })();
</script>

@include('partials.tailwind-config')

<link
    href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&amp;family=Geist+Mono:wght@400;500;600&amp;display=swap"
    rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
    rel="stylesheet">

<style>
    :root {
        color-scheme: light;
        --color-brand-pink: 243 127 148;
        --color-brand-pink-soft: 255 236 238;
        --color-brand-pink-tint: 255 217 221;
        --color-primary: 159 61 82;
        --color-primary-container: 243 127 148;
        --color-on-primary-container: 109 23 46;
        --color-secondary: 87 96 98;
        --color-secondary-container: 219 228 230;
        --color-on-secondary-container: 93 102 104;
        --color-tertiary: 0 109 58;
        --color-error: 186 26 26;
        --color-error-container: 255 218 214;
        --color-on-error-container: 147 0 10;
        --color-background: 249 249 249;
        --color-surface-low: 236 245 247;
        --color-surface: 231 239 241;
        --color-surface-high: 225 234 236;
        --color-surface-lowest: 255 255 255;
        --color-on-surface: 21 29 31;
        --color-on-surface-variant: 85 66 68;
        --color-outline: 136 114 116;
        --color-outline-variant: 219 192 195;
        --color-inverse-surface: 41 50 52;
        --color-inverse-on-surface: 233 242 244;
        --hatched-pink-bg: #FFECEE;
        --shadow-card: 0 2px 14px -2px rgba(159, 61, 82, 0.06), 0 1px 3px rgba(159, 61, 82, 0.03);
        --shadow-card-hover: 0 10px 26px -6px rgba(159, 61, 82, 0.11), 0 2px 8px rgba(159, 61, 82, 0.04);
    }

    html.dark {
        color-scheme: dark;
        --color-brand-pink: 243 127 148;
        --color-brand-pink-soft: 56 29 37;
        --color-brand-pink-tint: 84 41 53;
        --color-primary: 255 178 189;
        --color-primary-container: 243 127 148;
        --color-on-primary-container: 255 196 205;
        --color-secondary: 191 200 202;
        --color-secondary-container: 52 58 63;
        --color-on-secondary-container: 198 205 207;
        --color-tertiary: 116 219 150;
        --color-error: 255 138 128;
        --color-error-container: 74 24 28;
        --color-on-error-container: 255 180 171;
        --color-background: 15 18 20;
        --color-surface-low: 31 36 40;
        --color-surface: 26 31 34;
        --color-surface-high: 42 48 53;
        --color-surface-lowest: 24 28 31;
        --color-on-surface: 237 240 242;
        --color-on-surface-variant: 170 164 168;
        --color-outline: 125 120 124;
        --color-outline-variant: 54 58 64;
        --color-inverse-surface: 237 240 242;
        --color-inverse-on-surface: 24 28 31;
        --hatched-pink-bg: #381D25;
        --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04);
        --shadow-card-hover: 0 12px 28px -4px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(243, 127, 148, 0.22);
    }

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
                var(--hatched-pink-bg) 4px,
                var(--hatched-pink-bg) 7px);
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
