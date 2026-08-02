import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    // Deep Navy / Slate (neutral scale, kept for reference)
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                    950: '#020617',
                },
                accent: {
                    // Marigold — warm coral-orange, the app's single brand hue
                    50: '#fdf3ee',
                    100: '#fbe3d5',
                    200: '#f6c7ab',
                    300: '#f0a67c',
                    400: '#e97f4c',
                    500: '#e0602c',
                    600: '#c94f22', // Light mode base
                    700: '#a53f1b',
                    800: '#7d3016',
                    900: '#5c2411',
                },
                brand2: {
                    // Deep teal — secondary structural color (links, trust accents)
                    50: '#eafaf6',
                    100: '#cdf1e8',
                    200: '#9de3d3',
                    300: '#63cdb8',
                    400: '#33ac97',
                    500: '#1a8a78',
                    600: '#0e6f66',
                    700: '#0b5850',
                    800: '#0a453f',
                    900: '#083732',
                },
                avatar: {
                    rose: { 100: '#fbe4e9', 600: '#d9556f' },
                    amber: { 100: '#faedd6', 600: '#c98a1f' },
                    teal: { 100: '#ddf3ec', 600: '#1f9e82' },
                    indigo: { 100: '#e3e9fb', 600: '#4c6fd6' },
                    violet: { 100: '#f0e4f9', 600: '#9457c9' },
                    terracotta: { 100: '#fae4d8', 600: '#c15a2e' },
                },
                support: {
                    violet: '#8b5cf6',
                    amber: '#f59e0b',
                }
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
                'glow': '0 0 15px rgba(8, 145, 178, 0.25)',
                'glow-dark': '0 0 15px rgba(34, 211, 238, 0.15)',
            }
        },
    },

    plugins: [forms],
};
