import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                brand: {
                    navy: '#0B1120',      // Warna Utama (Dark Navy / Obsidian)
                    slate: '#1E293B',     // Dark Surface sekunder
                    blue: '#2563EB',      // Aksen Teknologi (Royal Tech Blue)
                    blueHover: '#1D4ED8', // Hover state aksen
                    light: '#F8FAFC',     // Background sekunder terang
                    border: '#E2E8F0',    // Garis pembatas halus
                },
            },
        },
    },

    plugins: [],
};