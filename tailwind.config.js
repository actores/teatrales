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
        // =========================================================================
        // ¡CRUCIAL!: Registramos los componentes de backend y los traits de Livewire
        // =========================================================================
        './app/Livewire/**/*.php',
        './app/Http/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                // Fondos oscuros teatrales
                ink: '#050207',
                night: '#12081a',
                deep: '#1e0d2b',
                plum: '#3b1a54',
                velvet: '#642D8E',
                
                // Variaciones de Amarillos / Verdes Dorados
                gold: '#FDBE12',
                'gold-lt': '#D4DF2F', // El tono verde-limón / dorado corporativo
                'gold-dim': '#b88a0d',
                'gold-ivory': '#f2e8d0', // Agregamos este para el texto claro del welcome
                
                // Tonos limpios / Crema
                cream: '#ffffff',
                'cream-dim': '#e0e0e0',
                
                // Alertas y acentos de diseño premium
                red: '#ED3E2A',
                sage: '#1EA69C',
                'sage-lt': '#3ecfc3',
                rust: '#EB128A', // El magenta vibrante institucional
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