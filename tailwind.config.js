import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50: '#f0f3f8',
                    100: '#d9e0ed',
                    200: '#b3c1db',
                    300: '#8da2c9',
                    400: '#6683b7',
                    500: '#4a6fa5',
                    600: '#1a2332',
                    700: '#151c28',
                    800: '#10161e',
                    900: '#0b0f14',
                },
                gold: {
                    50: '#fdf8f0',
                    100: '#f9edda',
                    200: '#f0d6a8',
                    300: '#e8c478',
                    400: '#d4a853',
                    500: '#c49a3c',
                    600: '#a07d2e',
                    700: '#7c6123',
                    800: '#58451a',
                    900: '#342810',
                },
                cream: {
                    50: '#fefcf9',
                    100: '#fdfaf4',
                    200: '#f8f6f1',
                    300: '#f0ebe0',
                    400: '#e8e0cf',
                    500: '#dcd0b8',
                },
            },
        },
    },
    plugins: [forms],
};
