import { defineStore } from 'pinia';
import { DateTime } from 'luxon';

export const useResourceTableStore = defineStore('resourceTable', {
    state: () => ({
        tables: {},
    }),

    getters: {
        // FILTERS
        getFilterValue:  (state) => (key, name) => state.tables[key]?.filters[name] ?? null,
        getFilterParams: (state) => (key) => ({ filters: {...(state.tables[key]?.filters ?? {})} }),
        isFiltersOpen:   (state) => (key) => state.tables[key]?.isFiltersOpen,
        getFilters:      (state) => (key) => state.tables[key].filters,

        // OTHER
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

        // SETTERS
        setData(key, data) {
            if (!this.tables[key])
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
        setFilters(key, filters) {
            if (!this.tables[key]) return;

            this.tables[key].filters = { ...filters };
        },
        toggleFiltersVisible(key) {
            if (!this.tables[key])
                return

            this.tables[key].isFiltersOpen = !this.tables[key]?.isFiltersOpen
        },

        deleteFilterValue(key, name) {
            if (!this.tables[key])
                return;

            delete this.tables[key].filters[name];
        },
        resetFilters(key) {
            if (!this.tables[key])
                return;

            this.tables[key].filters = {};
        },

        destroy(key) {
            delete this.tables[key];
        },
    },
});
