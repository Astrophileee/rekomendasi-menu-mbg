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
                primary: {
                    50: '#f0f5fa',
                    100: '#e1ebf4',
                    200: '#c3d8e9',
                    300: '#a5c4df',
                    400: '#689dca',
                    500: '#2c76b5',
                    600: '#0f4c81',
                    700: '#0d4474',
                    800: '#0b3961',
                    900: '#092f4f',
                }
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
