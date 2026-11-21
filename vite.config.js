import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/student.css', 'resources/js/student/main.jsx', 'resources/css/certificate.css'],
            refresh: true,
        }),
        react(),
    ],
    build: {
        rollupOptions: {
            output: {
                // Libraries change far less often than our own code, so phones
                // keep these files across our updates instead of downloading
                // them again.
                manualChunks(id) {
                    if (!id.includes('node_modules')) return undefined;
                    if (/node_modules[\\/](gsap|lenis)[\\/]/.test(id)) return 'motion';
                    if (/node_modules[\\/](react|react-dom|react-router|react-router-dom|scheduler|axios)[\\/]/.test(id)) return 'vendor';
                    return undefined;
                },
            },
        },
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
