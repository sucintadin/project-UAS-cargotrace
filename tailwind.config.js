/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Http/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            colors: {
                cosmic: {
                    bg: '#070615',
                    panel: '#0e0c25',
                    card: 'rgba(17, 15, 42, 0.78)',
                    border: 'rgba(139, 92, 246, 0.2)',
                },
            },
        },
    },
    plugins: [],
};
