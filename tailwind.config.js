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
                    50: '#E8F1F4',
                    100: '#C9DDE4',
                    200: '#9BBFCB',
                    300: '#6A9AAB',
                    400: '#3D7386',
                    500: '#123B4A',
                    600: '#0F3240',
                    700: '#0C2833',
                    800: '#091F28',
                    900: '#071820',
                    950: '#041015',
                },
                lime: {
                    400: '#C6EC5A',
                    500: '#B7E33C',
                    600: '#9BC72A',
                },
                ink: {
                    50: '#F4F5F0',
                    100: '#E6E8E2',
                    200: '#D0D4CC',
                    300: '#A8AEA6',
                    400: '#7C847C',
                    500: '#5C645E',
                    600: '#454C48',
                    700: '#343A37',
                    800: '#2A3136',
                    900: '#20272D',
                    950: '#20272D',
                },
                paper: '#F4F5F0',
                stone: '#D9DDD4',
            },
            fontFamily: {
                sans: ['Manrope', ...defaultTheme.fontFamily.sans],
                display: ['Syne', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.7s ease-out forwards',
            },
            keyframes: {
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            boxShadow: {
                soft: '0 18px 40px -24px rgba(18, 59, 74, 0.45)',
            },
            maxWidth: {
                site: '76rem',
            },
        },
    },

    plugins: [forms],
};
