import './bootstrap'
import './helpers';
import './reset';
import { initTheme } from './theme';
import { initSeason } from './season.js';
import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import * as derectives from "./derectives";
import { ZiggyVue } from "ziggy-js";
import MainLayout from '../views/layouts/MainLayout.vue';
import LoadingOverlay from '../views/components/LoadingOverlay.vue';

initTheme();
initSeason();

createInertiaApp({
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

    resolve: async (name) => {
        const pages = import.meta.glob("../views/pages/**/*.vue");

        const importPage = pages[`../views/pages/${name}.vue`];

        const page = await importPage();

        const exceptions = ['httpError/', 'NoEmail']
        const isException = exceptions.some(n => name.startsWith(n))

        if (!isException) {
            page.default.layout ??= MainLayout;
        }

        return page;
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => [
            h(App, props),
            h(LoadingOverlay),
        ]});

        app.use(plugin);
        app.use(ZiggyVue, Ziggy);
        app.directive("outsideClick", derectives.outsideClick);
        app.directive("tooltip",      derectives.tooltip);
        app.mount(el);
    },
});
