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
                campus: {
                    primary: '#9F1239',       // warna utama kampus
                    primaryDark: '#881337',   // hover / active
                    accent: '#FDA4AF',        // focus / ring
                },
            },
        },
    },

    plugins: [forms],
};
