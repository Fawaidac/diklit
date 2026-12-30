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
            const allowedThemes = ['pink', 'green', 'burgundy'];
            const savedColorTheme = localStorage.getItem('diklit_color_theme');
            const colorTheme = allowedThemes.includes(savedColorTheme) ? savedColorTheme : 'pink';
            document.documentElement.setAttribute('data-color-theme', colorTheme);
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
        --color-secondary: 112 96 86;
        --color-secondary-container: 233 216 205;
        --color-on-secondary-container: 107 90 79;
        --color-tertiary: 0 109 58;
        --color-error: 186 26 26;
        --color-error-container: 255 218 214;
        --color-on-error-container: 147 0 10;
        --color-background: 249 249 249;
        --color-surface-low: 251 242 236;
        --color-surface: 246 234 225;
        --color-surface-high: 240 225 215;
        --color-surface-dim: 226 207 194;
        --color-surface-lowest: 255 255 255;
        --color-on-surface: 21 29 31;
        --color-on-surface-variant: 85 66 68;
        --color-outline: 136 114 116;
        --color-outline-variant: 219 192 195;
        --color-inverse-surface: 41 50 52;
        --color-inverse-on-surface: 249 240 234;
        --hatched-pink-bg: #FFECEE;
        --gradient-brand-from: #8A2440;
        --gradient-brand-via: #AC3F5B;
        --gradient-brand-to: #D4637F;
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
        --gradient-brand-from: #4C1223;
        --gradient-brand-via: #6F1E35;
        --gradient-brand-to: #993350;
        --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04);
        --shadow-card-hover: 0 12px 28px -4px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(243, 127, 148, 0.22);
    }

    /* Color Theme: Emerald & Soft Sage */
    html[data-color-theme="green"] {
        --color-brand-pink: 22 163 74;
        --color-brand-pink-soft: 233 247 236;
        --color-brand-pink-tint: 200 235 207;
        --color-primary: 20 108 46;
        --color-primary-container: 22 163 74;
        --color-on-primary-container: 12 71 30;
        --color-secondary: 81 96 84;
        --color-secondary-container: 213 223 208;
        --color-on-secondary-container: 72 86 75;
        --color-surface-low: 244 246 241;
        --color-surface: 235 240 230;
        --color-surface-high: 225 232 220;
        --color-surface-dim: 202 212 198;
        --color-on-surface-variant: 67 81 70;
        --color-outline: 111 128 114;
        --color-outline-variant: 194 209 196;
        --color-inverse-on-surface: 238 245 236;
        --hatched-pink-bg: #E9F7EC;
        --gradient-brand-from: #0F5A26;
        --gradient-brand-via: #147D34;
        --gradient-brand-to: #22A84D;
        --shadow-card: 0 2px 14px -2px rgba(20, 108, 46, 0.07), 0 1px 3px rgba(20, 108, 46, 0.03);
        --shadow-card-hover: 0 10px 26px -6px rgba(20, 108, 46, 0.13), 0 2px 8px rgba(20, 108, 46, 0.05);
    }

    html.dark[data-color-theme="green"] {
        --color-brand-pink: 52 199 89;
        --color-brand-pink-soft: 24 46 31;
        --color-brand-pink-tint: 35 71 46;
        --color-primary: 134 239 172;
        --color-primary-container: 22 163 74;
        --color-on-primary-container: 187 247 208;
        --color-secondary: 186 202 189;
        --color-secondary-container: 47 59 50;
        --color-on-secondary-container: 196 209 199;
        --color-surface-low: 27 35 30;
        --color-surface: 23 30 26;
        --color-surface-high: 38 48 41;
        --color-on-surface-variant: 162 174 165;
        --color-outline: 115 128 118;
        --color-outline-variant: 50 62 54;
        --hatched-pink-bg: #182E1F;
        --gradient-brand-from: #0B2E16;
        --gradient-brand-via: #104722;
        --gradient-brand-to: #1A6B34;
        --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04);
        --shadow-card-hover: 0 12px 28px -4px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(52, 199, 89, 0.28);
    }

    /* Color Theme: Burgundy & Cream */
    html[data-color-theme="burgundy"] {
        --color-brand-pink: 141 43 66;
        --color-brand-pink-soft: 246 233 236;
        --color-brand-pink-tint: 232 205 211;
        --color-primary: 107 29 48;
        --color-primary-container: 141 43 66;
        --color-on-primary-container: 74 18 32;
        --color-secondary: 111 96 88;
        --color-secondary-container: 225 212 197;
        --color-on-secondary-container: 92 78 71;
        --color-surface-low: 249 244 236;
        --color-surface: 242 234 224;
        --color-surface-high: 234 224 212;
        --color-surface-dim: 217 204 189;
        --color-on-surface-variant: 88 68 71;
        --color-outline: 138 114 118;
        --color-outline-variant: 214 194 196;
        --color-inverse-on-surface: 247 241 232;
        --hatched-pink-bg: #F6E9EC;
        --gradient-brand-from: #541322;
        --gradient-brand-via: #781F35;
        --gradient-brand-to: #A33A52;
        --shadow-card: 0 2px 14px -2px rgba(107, 29, 48, 0.07), 0 1px 3px rgba(107, 29, 48, 0.03);
        --shadow-card-hover: 0 10px 26px -6px rgba(107, 29, 48, 0.13), 0 2px 8px rgba(107, 29, 48, 0.05);
    }

    html.dark[data-color-theme="burgundy"] {
        --color-brand-pink: 194 89 112;
        --color-brand-pink-soft: 54 24 32;
        --color-brand-pink-tint: 84 36 49;
        --color-primary: 235 162 178;
        --color-primary-container: 141 43 66;
        --color-on-primary-container: 242 195 205;
        --color-secondary: 204 194 187;
        --color-secondary-container: 59 50 47;
        --color-on-secondary-container: 212 203 197;
        --color-surface-low: 34 29 30;
        --color-surface: 29 25 26;
        --color-surface-high: 46 39 41;
        --color-on-surface-variant: 178 164 166;
        --color-outline: 130 116 118;
        --color-outline-variant: 62 50 53;
        --hatched-pink-bg: #361820;
        --gradient-brand-from: #2E0B14;
        --gradient-brand-via: #4A1422;
        --gradient-brand-to: #6E2236;
        --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04);
        --shadow-card-hover: 0 12px 28px -4px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(194, 89, 112, 0.28);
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
                rgb(var(--color-brand-pink)),
                rgb(var(--color-brand-pink)) 4px,
                var(--hatched-pink-bg) 4px,
                var(--hatched-pink-bg) 7px);
    }

    .bar-hatched-neutral {
        background-image: repeating-linear-gradient(-45deg,
                rgb(var(--color-surface-high)),
                rgb(var(--color-surface-high)) 4px,
                rgb(var(--color-surface-lowest)) 4px,
                rgb(var(--color-surface-lowest)) 7px);
    }

    .bg-brand-gradient {
        background-image: linear-gradient(135deg,
                var(--gradient-brand-from),
                var(--gradient-brand-via),
                var(--gradient-brand-to));
    }

    .bg-brand-gradient-r {
        background-image: linear-gradient(90deg,
                var(--gradient-brand-from),
                var(--gradient-brand-via),
                var(--gradient-brand-to));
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
