import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/dashboard.css',
                'resources/css/home.css',
                'resources/css/login.css',
                'resources/css/register.css',
                'resources/js/dashboard.js',
                'resources/js/home.js'
            ],
            refresh: true,
        }),
    ],
});