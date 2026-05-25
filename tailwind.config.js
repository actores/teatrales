import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {
        extend: {
            colors: {
                ink: '#050207',
                night: '#12081a',
                deep: '#1e0d2b',
                plum: '#3b1a54',
                velvet: '#642D8E',
                gold: '#FDBE12',
                'gold-lt': '#D4DF2F',
                'gold-dim': '#b88a0d',
                cream: '#ffffff',
                'cream-dim': '#e0e0e0',
                red: '#ED3E2A',
                sage: '#1EA69C',
                'sage-lt': '#3ecfc3',
                rust: '#EB128A',
            },
            fontFamily: {
                display: ['"Playfair Display"', 'serif'],
                serif: ['"Cormorant Garamond"', 'serif'],
                mono: ['"DM Mono"', 'monospace'],
                sans: ['Inter', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};