import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/tambah-admin.css',
                'resources/js/tambah-admin.js',
                'resources/js/login.js',
                'resources/css/login.css',
            ],
            refresh: true,
        }),
    ],
});
