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
Object.assign(palette, {
    lightBlue: colors.sky,
    warmGray: colors.stone,
    trueGray: colors.neutral,
    coolGray: colors.gray,
    blueGray: colors.slate,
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
            'primary' : '#692BD8',
            'secondary' : '#BC2E94'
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
                'sans': ['Raleway', ...defaultTheme.fontFamily.sans],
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
