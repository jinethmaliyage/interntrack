import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"DM Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Bricolage Grotesque"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                page: 'rgb(var(--bg) / <alpha-value>)',
                surface: 'rgb(var(--surface) / <alpha-value>)',
                raised: 'rgb(var(--surface-2) / <alpha-value>)',
                line: 'rgb(var(--line) / <alpha-value>)',
                fg: 'rgb(var(--fg) / <alpha-value>)',
                muted: 'rgb(var(--muted) / <alpha-value>)',
                accent: {
                    DEFAULT: 'rgb(var(--accent) / <alpha-value>)',
                    fg: 'rgb(var(--on-accent) / <alpha-value>)',
                },

                paper: '#F4F6FB',
                ink: { DEFAULT: '#111827', soft: '#4B5563' },
                brand: {
                    50: '#EEF0FF',
                    100: '#DDE1FF',
                    200: '#BCC4FF',
                    500: '#4455E8',
                    600: '#3342D1',
                    700: '#2A35A8',
                    900: '#1B2269',
                },
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-up': 'fade-up .45s ease-out both',
            },
        },
    },

    plugins: [forms],
};