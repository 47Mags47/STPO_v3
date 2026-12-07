import './bootstrap'
import './helpers';
import './reset';
import { initTheme } from './theme';
import { initSeason } from './season.js';
import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { createPinia } from 'pinia'
import * as derectives from "./derectives";
import { ZiggyVue } from "ziggy-js";
import MainLayout from '../views/layouts/MainLayout.vue';
import LoadingOverlay from '../views/components/LoadingOverlay.vue';


initTheme();
initSeason();

const layoutExceptions = ['httpError/', 'NoEmail'];
const pinia = createPinia()

createInertiaApp({
    // Резолвинг страниц генерируется плагином @inertiajs/vite
    pages: {
        path: '../views/pages',
        extension: '.vue',
    },

    // Штатный механизм layout'ов Inertia v3 вместо мутации page.default.layout
    layout: (name) => layoutExceptions.some(n => name.startsWith(n)) ? null : MainLayout,

    defaults: {
        visitOptions: (href, options) => {
            const socketId = window.socketId?.();

            if (!socketId)
                return options;

            return {
                ...options,
                headers: {
                    ...options.headers,
                    'X-Socket-ID': socketId,
                },
            };
        },
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => [
            h(App, props),
            h(LoadingOverlay),
        ]});

        app.use(plugin);
        app.use(ZiggyVue);
        app.use(pinia);
        app.directive("outsideClick", derectives.outsideClick);
        app.directive("tooltip",      derectives.tooltip);
        app.mount(el);
    },
});
