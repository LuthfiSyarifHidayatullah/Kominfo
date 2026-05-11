import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                display: ['Sora', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Brand palette - blue resmi kominfo
                brand: {
                    50:  '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#1d4ed8',
                    700: '#1e3a8a',
                    800: '#172554',
                    900: '#0f172a',
                },
                accent: {
                    50:  '#fff7ed',
                    100: '#ffedd5',
                    400: '#fb923c',
                    500: '#f97316',
                    600: '#ea580c',
                },
                ink: {
                    50:  '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                },
            },
            backgroundImage: {
                'grid-fade': 'radial-gradient(ellipse at top, rgba(59,130,246,0.18), transparent 60%)',
                'hero-mesh':
                    'radial-gradient(800px 400px at 10% 0%, rgba(59,130,246,0.35), transparent 60%), radial-gradient(600px 300px at 90% 10%, rgba(249,115,22,0.25), transparent 60%), radial-gradient(600px 400px at 50% 100%, rgba(29,78,216,0.25), transparent 60%)',
            },
            boxShadow: {
                'soft': '0 10px 30px -12px rgba(15, 23, 42, 0.15)',
                'glow': '0 0 0 1px rgba(59,130,246,0.15), 0 20px 40px -20px rgba(59,130,246,0.45)',
            },
            borderRadius: {
                '4xl': '2rem',
            },
            animation: {
                'marquee': 'marquee 35s linear infinite',
                'fade-up': 'fadeUp 0.6s ease-out both',
            },
            keyframes: {
                marquee: {
                    '0%':   { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                fadeUp: {
                    '0%':   { opacity: 0, transform: 'translateY(12px)' },
                    '100%': { opacity: 1, transform: 'translateY(0)' },
                },
            },
        },
    },
    plugins: [forms, typography],
};
