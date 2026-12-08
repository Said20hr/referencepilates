const defaultTheme = require('tailwindcss/defaultTheme');
const colors = require('tailwindcss/colors');

// Tailwind 3 renamed a few palettes; reading the old names through `colors`
// prints a deprecation warning on every build. Copy the current palettes and
// keep the old names as plain aliases so existing class names still work.
const deprecatedColors = ['lightBlue', 'warmGray', 'trueGray', 'coolGray', 'blueGray'];
const palette = Object.fromEntries(
    Object.entries(Object.getOwnPropertyDescriptors(colors))
        .filter(([name]) => !deprecatedColors.includes(name))
        .map(([name, descriptor]) => [name, descriptor.value])
);

// ── Référence Pilates palette ────────────────────────────────────────────
// One warm palette for every page. Neutral greys become warm stone/espresso
// tones, and every accent hue (teal, blue, purple, pink…) becomes sage.
// Status colours (red, amber, green, emerald) are kept as they are.
const warm = {
    50: '#fbf9f6', 100: '#f5f0eb', 200: '#ece4da', 300: '#dfd6cb', 400: '#b5a597',
    500: '#8f7d70', 600: '#7a6558', 700: '#5c4a3e', 800: '#3f2f25', 900: '#322218', 950: '#1f150f',
};
const sage = {
    50: '#f1f7f6', 100: '#dcecea', 200: '#bcdcd8', 300: '#90cdc5', 400: '#6fb3aa',
    500: '#5a9e96', 600: '#3d7b74', 700: '#336660', 800: '#2b524e', 900: '#243f3c', 950: '#142624',
};
const gold = {
    50: '#fbf7ef', 100: '#f5ecd8', 200: '#ebd9b2', 300: '#ddc38c', 400: '#d2b57a',
    500: '#c8a96a', 600: '#a98a4e', 700: '#86693a', 800: '#634d2b', 900: '#45361f', 950: '#2a2013',
};

Object.assign(palette, {
    // neutrals
    gray: warm, slate: warm, zinc: warm, neutral: warm, stone: warm,
    warmGray: warm, trueGray: warm, coolGray: warm, blueGray: warm,
    // accents
    teal: sage, cyan: sage, sky: sage, lightBlue: sage, blue: sage, indigo: sage,
    violet: sage, purple: sage, fuchsia: sage, pink: sage, rose: sage,
    yellow: gold,
    // brand shortcuts
    sage, gold, espresso: warm[900],
});
const plugin = require("tailwindcss/plugin");
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js"
    ],

    // Classes that were only referenced by removed legacy admin files. Kept so
    // the compiled stylesheet stays identical to the current design.
    safelist: [
        'bg-blueGray-300', 'bg-slate-100', 'bg-slate-200', 'bg-slate-300', 'bg-slate-400',
        'bg-slate-800', 'bg-slate-900', 'bg-yellow-400', 'border-gray-400', 'border-secondary',
        'contents', 'shrink', 'float-right', 'hover:bg-purple-700', 'hover:opacity-100', 'invert',
        'isolate', 'justify-evenly', 'lg:px-4', 'list-item', 'lowercase', 'mb-0', 'me-1', 'me-4',
        'mx-3', 'opacity-10', 'opacity-5', 'ordinal', 'overline', 'pe-2', 'px-0', 'shadow-none',
        'shadow-primary', 'text-secondary', 'text-slate-200', 'xl:mx-2', 'xl:p-3', 'xl:px-4', 'xl:w-1/4',
    ],

    theme: {
        colors: {
            ...palette,
            'primary' : '#3d7b74',
            'secondary' : '#c8a96a'
        },
        borderRadius: {
            'none': '0',
            'sm': '0.125rem',
            DEFAULT: '0.25rem',
            DEFAULT: '4px',
            'md': '0.375rem',
            'lg': '0.5rem',
            'xl': '0.9rem',
            '2xl': '1.25rem',
            'full': '9999px',
            'large': '12px',
            '4xl': '35%',
        },
        container: {
            padding: {
                DEFAULT: '2rem',
                sm: '2rem',
                lg: '1rem',
                xl: '1rem',
                '2xl': '1rem',
            },
        },
        extend: {
            // Repeated here because the Flowbite plugin extends gray/blue/purple…
            // with its own colours, which would otherwise win.
            colors: {
                gray: warm, slate: warm, teal: sage, cyan: sage, sky: sage, blue: sage, indigo: sage,
                violet: sage, purple: sage, fuchsia: sage, pink: sage, rose: sage, yellow: gold,
                primary: sage[600], secondary: gold[500],
            },
            minHeight: {
                "screen-75": "75vh",
            },
            fontSize: {
                55: "55rem",
            },
            opacity: {
                80: ".8",
            },
            zIndex: {
                2: 2,
                3: 3,
            },
            inset: {
                "-100": "-100%",
                "-225-px": "-225px",
                "-160-px": "-160px",
                "-150-px": "-150px",
                "-94-px": "-94px",
                "-50-px": "-50px",
                "-29-px": "-29px",
                "-20-px": "-20px",
                "25-px": "25px",
                "40-px": "40px",
                "95-px": "95px",
                "145-px": "145px",
                "195-px": "195px",
                "210-px": "210px",
                "260-px": "260px",
            },
            height: {
                "95-px": "95px",
                "70-px": "70px",
                "350-px": "350px",
                "500-px": "500px",
                "600-px": "600px",
                "776-px": "776px",
            },
            maxHeight: {
                "860-px": "860px",
            },
            maxWidth: {
                "100-px": "100px",
                "120-px": "120px",
                "150-px": "150px",
                "180-px": "180px",
                "200-px": "200px",
                "210-px": "210px",
                "580-px": "580px",
            },
            minWidth: {
                "140-px": "140px",
                48: "12rem",
            },
            backgroundSize: {
                full: "100%",
            },
            fontFamily: {
                'sans': ['Manrope', ...defaultTheme.fontFamily.sans],
                'serif': ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
                'display': ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            keyframes: {
                'swing': {
                    '0%,100%' : { transform: 'rotate(15deg)' },
                    '50%' : { transform: 'rotate(-15deg)' },
                }
            },
            animation: {
                'swing': 'swing 1s infinite'
            }
        },
    },
    variants: [
        "responsive",
        "group-hover",
        "focus-within",
        "first",
        "last",
        "odd",
        "even",
        "hover",
        "focus",
        "active",
        "visited",
        "disabled",
    ],
    plugins: [
        require("@tailwindcss/forms"),
        require('flowbite/plugin'),
        require('@tailwindcss/typography'),

    ],
};
