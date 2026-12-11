import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './app/**/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#f3f6fb',
                    100: '#e4ebf5',
                    200: '#c9d7e9',
                    300: '#9fb8d4',
                    400: '#6f92ba',
                    500: '#4c73a0',
                    600: '#3a5b85',
                    700: '#304a6c',
                    800: '#223a58',
                    900: '#13294b',
                    950: '#0b1b33',
                },
                brand: {
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    200: '#a7f3d0',
                    300: '#6ee7b7',
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    800: '#065f46',
                    900: '#064e3b',
                    950: '#022c22',
                },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 8px 24px -12px rgb(15 23 42 / 0.12)',
                pop: '0 24px 60px -24px rgb(11 27 51 / 0.35)',
            },
            keyframes: {
                'toast-in': {
                    '0%': { opacity: '0', transform: 'translateY(8px) scale(0.98)' },
                    '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
                },
            },
            animation: {
                'toast-in': 'toast-in 180ms ease-out',
            },
        },
    },
    plugins: [forms],
};
