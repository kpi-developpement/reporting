import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

// Port du serveur Vite (rechargement à chaud) ; surchargé par docker-compose.
const vitePort = Number(process.env.VITE_PORT || 5173);

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Interface utilisateur (CSS pur, sans Tailwind)
                'resources/views/utilisateur/utilisateur.css',
                'resources/views/utilisateur/utilisateur.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        host: process.env.VITE_HOST || 'localhost',
        port: vitePort,
        strictPort: true,
        hmr: { host: process.env.VITE_HMR_HOST || 'localhost', port: vitePort },
        watch: {
            usePolling: process.env.VITE_USE_POLLING === 'true',
            ignored: ['**/storage/framework/views/**', '**/vendor/**'],
        },
    },
});
