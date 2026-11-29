import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/sales-fit.css',
                'resources/js/sales-fit.js',
                'resources/js/offline.js',
            ],
            refresh: true,
        }),
    ],
});
