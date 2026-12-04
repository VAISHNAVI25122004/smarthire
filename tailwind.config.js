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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#eef4ff',
                    100: '#dbe7ff',
                    200: '#bfd3ff',
                    300: '#93b5fd',
                    400: '#6090f8',
                    500: '#3b6ef0',
                    600: '#2452d6',
                    700: '#1d42b0',
                    800: '#1d3a8c',
                    900: '#1c3372',
                },
            },
        },
    },

    plugins: [forms],
};