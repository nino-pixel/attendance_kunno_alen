import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#fff3e8',  // Lightest peach
                    100: '#ffe4d1', // Light peach
                    200: '#ffc5a3', // Medium peach
                    300: '#ff6b1a', // Vibrant orange
                },
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
    ],
};
