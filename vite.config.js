import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/scss/app.scss', 'resources/js/app.js'],
            refresh: true,
        }),
        react(),
    ],
    css: {
        preprocessorOptions: {
            // Bootstrap 5.3 masih memakai @import Sass lama; sembunyikan peringatan deprecation.
            scss: { quietDeps: true, silenceDeprecations: ['import', 'global-builtin', 'color-functions', 'legacy-js-api'] },
        },
    },
    build: {
        chunkSizeWarningLimit: 1600,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
