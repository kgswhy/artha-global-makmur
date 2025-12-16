import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
        host: '0.0.0.0',
        hmr: {
            host: process.env.VITE_HOST || 'localhost',
            protocol: process.env.VITE_HTTPS === 'true' ? 'wss' : 'ws',
        },
        strictPort: false,
        allowedHosts: [
            'localhost',
            '.ngrok.io',
            '.ngrok-free.app',
            '.ngrok.app',
        ],
    },
    build: {
        assetsDir: 'assets',
        manifest: true,
    },
});
