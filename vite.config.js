import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import inertia from '@inertiajs/vite'

import vue from "@vitejs/plugin-vue";

const env = loadEnv("all", process.cwd());

export default defineConfig({
    resolve: {
        alias: {
            "@storage":     "/resources/js/storage",
            "@components":  "/resources/views/components",
            "@widjets":     "/resources/views/widjets",
            "@layouts":     "/resources/views/layouts",
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/css/main.css',
                'resources/sass/app.sass',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
        inertia({
            ssr: {
                entry: 'resources/js/ssr.js',
            },
        }),
        vue(),
        tailwindcss()
    ],
    css: {
        preprocessorOptions: {
            sass: {
                additionalData: `@use '/resources/sass/abstracts' as *\n`,
            },
        },
    },
    server: {
        host: true,
        port: env.VITE_ASSET_PORT,
        strictPort: true,
        hmr: {
            host: env.VITE_ASSET_HOST,
            port: env.VITE_ASSET_PORT,
        },
        watch: {
            ignored: [
                '**/vendor/**',
                '**/node_modules/**',
                '**/storage/**',
                '**/tests/**',
            ],
        },
    },
});
