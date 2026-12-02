import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import plugin from 'tailwindcss/plugin';

const poppins = plugin(({ addBase }) => {
    for (const weight of [400, 500, 600, 700]) {
        addBase({
            '@font-face': {
                fontFamily: 'Poppins',
                fontStyle: 'normal',
                fontWeight: String(weight),
                fontDisplay: 'swap',
                src: `url('../fonts/poppins/poppins-latin-${weight}-normal.woff2') format('woff2')`,
            },
        });
    }
});

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                water: {
                    light: '#e3ebfe',
                    ink: '#003754',
                    navy: '#053754',
                    cyan: '#32c2d8',
                    divider: '#0e536f',
                },
            },
            backgroundImage: {
                'water-waves': [
                    'repeating-radial-gradient(ellipse at 29% -75%, transparent 0 11%, #13728a66 12% 13%, transparent 14% 20%)',
                    'repeating-radial-gradient(ellipse at 107% 135%, transparent 0 8%, #0e536f 9% 10%, transparent 11% 18%)',
                ].join(', '),
            },
        },
    },

    plugins: [forms, poppins],
};
