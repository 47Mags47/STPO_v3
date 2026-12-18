import { defineStore } from 'pinia';

export const useNewResourceTableStore = defineStore('newResourceTable', {
    state: () => ({
        table: {},
    }),

    getters: {
        // DATA, META, LINKS
        getData: (state) => (key) =>
            state.table[key]?.data?.length
                ? state.table[key].data
                : [],

        getMeta: (state) => (key) =>
            Object.keys(state.tables[key]?.meta ?? {}).length
                ? state.table[key].meta
                : {},

        getLinks: (state) => (key) =>
            Object.keys(state.tables[key]?.links ?? {}).length
                ? state.table[key].links
                : {},
    },

    actions: {
        // INIT
        create(key) {
            if (!this.table[key]) {
                this.table[key] = {
                    data: [],
                    meta: {},
                    links: {},
                };
            }
        },

        // DATA, META, LINKS
        setData(key, data) {
            if (!this.table[key] || !data)
                return;

            this.table[key].data = [...data];
        },
        setMeta(key, meta) {
            if (!this.table[key]) return;

            this.table[key].meta = { ...meta };
        },
        setLinks(key, links) {
            if (!this.table[key]) return;

            this.table[key].links = { ...links };
        },
    },
});
