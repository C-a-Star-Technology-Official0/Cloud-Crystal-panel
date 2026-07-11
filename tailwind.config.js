const colors = require('tailwindcss/colors');

// === ألوان C.a. Star الجديدة (استبدال gray) ===
const gray = {
    50: '#f0f0f0',      // فاتح جداً
    100: '#d4d4d4',     // signal
    200: '#b0b0b0',     
    300: '#888888',     // ash
    400: '#666666',     
    500: '#444444',     
    600: '#222222',     // concrete
    700: '#1a1a1a',     
    800: '#0f0f0f',     
    900: '#060606',     // st-bg-lite
    950: '#000000',     // st-bg-deep
};

module.exports = {
    content: [
        './resources/scripts/**/*.{js,ts,tsx}',
    ],
    theme: {
        extend: {
            fontFamily: {
                header: ['"IBM Plex Sans"', '"Roboto"', 'system-ui', 'sans-serif'],
            },
            colors: {
                black: '#131a20',
                primary: colors.blue,
                gray: gray,          // ← استبدل gray بألوانك
                neutral: gray,       // ← استبدل neutral بألوانك
                cyan: colors.cyan,
            },
            fontSize: {
                '2xs': '0.625rem',
            },
            transitionDuration: {
                250: '250ms',
            },
            borderColor: theme => ({
                default: theme('colors.neutral.400', 'currentColor'),
            }),
        },
    },
    plugins: [
        require('@tailwindcss/line-clamp'),
        require('@tailwindcss/forms')({
            strategy: 'class',
        }),
    ]
};