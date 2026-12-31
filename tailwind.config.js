import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Enums/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#1B3C53',
                    50: '#EEF4F8',
                    100: '#D4E4EE',
                    500: '#2F5D7C',
                    600: '#1B3C53',
                    700: '#142D3F',
                    800: '#0E202E',
                },
                secondary: '#2F5D7C',
                accent: {
                    DEFAULT: '#0F766E',
                    hover: '#115E59',
                },
                warm: '#EA580C',
                surface: '#F6F7F9',
            },
        },
    },

    plugins: [forms],
};
