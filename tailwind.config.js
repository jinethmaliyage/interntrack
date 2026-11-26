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
                paper: '#F4F6FA',
                ink: {
                    DEFAULT: '#111827',
                    soft: '#4B5563',
                },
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
        },
    },

    plugins: [forms],
};