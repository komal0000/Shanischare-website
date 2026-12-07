import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny, local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css', 'resources/js/admin.js'],
            refresh: true,
            fonts: [
                // Erode from Fontshare (ITF Free Font License), hosted here so pages need no other server.
                local('Erode', { src: 'resources/fonts/Erode-*.woff2' }),
                // Martel carries the Nepali (Devanagari) letters, which Erode does not have.
                bunny('Martel', { weights: [400, 600], subsets: ['devanagari'], preload: false }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
