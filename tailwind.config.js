import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Exact Stitch Design System tokens
                'primary': {
                    DEFAULT: '#0d631b',
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                },
                'surface-tint': '#1b6d24',
                'primary-container': '#2e7d32',
                'on-primary': '#ffffff',
                'on-primary-container': '#cbffc2',
                'primary-fixed': '#a3f69c',
                'primary-fixed-dim': '#88d982',

                'secondary': '#625e52',
                'secondary-container': '#e9e2d2',
                'secondary-fixed': '#e9e2d2',
                'on-secondary-container': '#686458',

                'tertiary': '#735c00',
                'tertiary-container': '#cca72f',
                'tertiary-fixed': '#ffe088',

                'surface': '#fbf9f8',
                'surface-bright': '#fbf9f8',
                'surface-cream': '#FFFDF7',
                'surface-dim': '#dbdad9',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f5f3f2',
                'surface-container': '#efeded',
                'surface-container-high': '#e9e8e7',
                'surface-container-highest': '#e4e2e1',
                'surface-variant': '#e4e2e1',
                'soft-beige': '#F3F2F1',

                'on-surface': '#1b1c1c',
                'on-surface-variant': '#40493d',
                'on-background': '#1b1c1c',
                'background': '#fbf9f8',

                'inverse-surface': '#303030',
                'inverse-on-surface': '#f2f0f0',
                'inverse-primary': '#88d982',

                'outline': '#707a6c',
                'outline-variant': '#bfcaba',
                'border-low-contrast': '#E5E7EB',

                'error': '#ba1a1a',
                'error-container': '#ffdad6',
                'on-error': '#ffffff',
                'on-error-container': '#93000a',

                'success': '#00703C',
            },
            spacing: {
                'stack-sm': '8px',
                'stack-md': '16px',
                'stack-lg': '32px',
                'container-max': '1280px',
                'unit': '4px',
                'gutter': '24px',
                'margin-mobile': '16px',
                'margin-desktop': '40px',
                'section-gap': '80px',
            },
            fontSize: {
                'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                'label-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }],
                'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.01em', fontWeight: '600' }],
                'title-lg': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.01em', fontWeight: '700' }],
                'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }],
            },
            borderRadius: {
                'DEFAULT': '0.25rem',
                'lg': '0.5rem',
                'xl': '0.75rem',
            },
        },
    },
    plugins: [],
};
