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
            colors: {
                brand: {
                    navy: '#071D33',
                    ocean: '#062139',
                    'ocean-hover': '#0B304D',
                    cyan: '#00C5D8',
                    'cyan-hover': '#55DCE8',
                    'cyan-light': '#A2E8EF',
                    'cyan-dark': '#08789B',
                    ink: '#202C35',
                    surface: '#F1F6F7',
                    border: '#CCEFF2',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            gridTemplateColumns: {
                landing: '0.8fr 1.2fr',
                'community-detail': 'minmax(12rem, 0.8fr) 1.2fr 18rem',
                receipt: 'auto minmax(0, 1fr)',
            },
            height: {
                'ocean-tank': '50rem',
            },
            maxWidth: {
                site: '90rem',
            },
            width: {
                progress: 'var(--progress-width)',
            },
        },
    },

    plugins: [forms],
};
