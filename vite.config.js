import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import {
    bunny
} from 'laravel-vite-plugin/fonts';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/motion.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Schibsted Grotesk', {
                    alias: 'site',
                    weights: [400, 500, 700, 800],
                    subsets: ['latin', 'latin-ext'],
                    preload: [{ weight: 400 }, { weight: 800 }],
                    fallbacks: ['system-ui', 'sans-serif'],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
    },
});