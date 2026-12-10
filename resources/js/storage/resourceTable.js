import { defineStore } from 'pinia';
import { DateTime } from 'luxon';

export const useResourceTableStore = defineStore('resourceTable', {
    state: () => ({
        tables: {},
    }),

    getters: {
        // DATA, META, LINKS
        getData: (state) => (key) =>
            state.tables[key]?.data?.length
                ? state.tables[key].data
                : [],

        getMeta: (state) => (key) =>
            Object.keys(state.tables[key]?.meta ?? {}).length
                ? state.tables[key].meta
                : {},

        getLinks: (state) => (key) =>
            Object.keys(state.tables[key]?.links ?? {}).length
                ? state.tables[key].links
                : {},

        // FILTERS
        getFilters: (state) => (key) => ({...state.tables[key]?.filters})
    },

    actions: {
        // INIT
        create(key) {
            if (!this.tables[key]) {
                this.tables[key] = {
                    filters: {},
                    isFiltersOpen: true,
                    data: [],
                    meta: {},
                    links: {},
                };
            }
        },

        // DATA, META, LINKS
        setData(key, data) {
            if (!this.tables[key] || !data)
                return;

            this.tables[key].data = [...data];
        },
        setMeta(key, meta) {
            if (!this.tables[key]) return;

            this.tables[key].meta = { ...meta };
        },
        setLinks(key, links) {
            if (!this.tables[key]) return;

            this.tables[key].links = { ...links };
        },

        // FILTERS
        setFilters(key, filters) {
            if (!this.tables[key]) return;

            const cleanedFilters = Object.fromEntries(
                Object.entries(filters).filter(([name, value]) => {
                    if (value === null || value === undefined || value === '') return false;

                    if (Array.isArray(value) || typeof value === 'string') {
                        return value.length > 0;
                    }

                    if (typeof value === 'object') {
                        return Object.keys(value).length > 0;
                    }

                    return true;
                })
            );

            if (Object.keys(cleanedFilters).length === 0) {
                this.tables[key].filters = {}
                return;
            }

            this.tables[key].filters = {...cleanedFilters};
        },

        toggleFiltersVisible(key) {
            this.tables[key].isFiltersOpen = !this.tables[key].isFiltersOpen
        },

        isFiltersOpen(key) {
            return this.tables[key].isFiltersOpen
        }
    },
});
