import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            publicDirectory: path.resolve(__dirname, '../smile.rsiaandini.com'),
            refresh: true,
        }),
    ],
    build: {
        outDir: 'build', // hasil build masuk public/build
    },
});