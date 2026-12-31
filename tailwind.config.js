/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
                heading: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            colors: {
                brand: {
                    navy: '#0f4c81',
                    orange: '#f97316',
                    green: '#16a34a',
                    slate: '#0f172a',
                    muted: '#475569',
                },
            },
        },
    },
    plugins: [],
};
