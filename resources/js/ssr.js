import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { ZiggyVue } from 'ziggy-js';
import { Ziggy } from './other/ziggy';
import MainLayout from '../views/layouts/MainLayout.vue';

const layoutExceptions = ['httpError/', 'NoEmail'];

createServer(page =>
    createInertiaApp({
        page,
        render: renderToString,

        // Резолвинг страниц генерируется плагином @inertiajs/vite
        pages: {
            path: '../views/pages',
            extension: '.vue',
        },

        layout: (name) => layoutExceptions.some(n => name.startsWith(n)) ? null : MainLayout,

        setup({ App, props, plugin }) {
            return createSSRApp({
                render: () => h(App, props),
            })
                .use(plugin)
                .use(ZiggyVue, Ziggy);
        },
    }),
);
