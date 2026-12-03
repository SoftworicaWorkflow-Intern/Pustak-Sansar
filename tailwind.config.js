import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                'brand-navy': '#0B3560',
                'brand-red': '#C8302B',
                'brand-cream': '#FCF9F0',
                'brand-ink': '#1A1F2B',
                'brand-gold': '#B8893B',
            },
            fontFamily: {
                nepali: ['"Mukta"', '"Noto Sans Devanagari"', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', '"Mukta"', ...defaultTheme.fontFamily.serif],
                sans: ['"Inter"', '"Mukta"', '"Noto Sans Devanagari"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                book: '0 10px 25px -5px rgba(11, 53, 96, 0.14), 0 4px 10px -4px rgba(11, 53, 96, 0.08)',
                'book-hover': '0 20px 35px -8px rgba(11, 53, 96, 0.24), 0 8px 16px -6px rgba(200, 48, 43, 0.12)',
            },
        },
    },

    plugins: [forms, typography],
};
