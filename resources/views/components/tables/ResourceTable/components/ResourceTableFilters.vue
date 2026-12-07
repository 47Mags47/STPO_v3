<script>
import Input from '../../../inputs/input/Input.vue';
import Filter from '../../../inputs/filter/Filter.vue';
import Ico from '../../../Ico.vue';
import { Form } from '@inertiajs/vue3';
import { http } from '../../../../../js/helpers/http.js';
import { useResourceTableStore } from '@stores';

export default {
    components: {
        Input,
        Filter,
        Form,
        Ico,
    },
    props: {
        // DEFAULT
        id: {
            type: String,
            default: `resource-table:${window.location.pathname}`
        },
        filters: {
            type: Array,
            default: () => []
        },
    },

    data() {
        return {
            resourceTableStore: useResourceTableStore(),
            filterValues: {}
        }
    },

    methods: {
        preparePropsFromFilter(filter) {
            const { type, label, ...rest } = filter;

            rest.value = this.resourceTableStore.getFilterValue(this.id, rest.name) ?? rest.value

            return rest;
        },

        // HANDLERS
<<<<<<< HEAD
=======
        applyFiltersHandler() {
            const form = this.$refs.filtersForm.$el;
            const formData = new FormData(form);

            const result = {};

            this.filters.forEach(({ name, type }) => {
                let value

                switch (type) {
                    case 'multiSelect':
                        value = formData
                            .getAll(`filters[${name}][]`)
                            .map(Number)
                        break

                    case 'date':
                        value = {
                            from: formData.get(`filters[${name}][from]`) ?? '',
                            to: formData.get(`filters[${name}][to]`) ?? '',
                        };
                        break;

                    case 'singleSelect':
                        value = formData.get(`filters[${name}]`)
                        break

                    case 'checkbox':
                        value = formData.has(`filters[${name}]`)
                        break

                    case 'selectPopup':
                        value = formData.get(`filters[${name}]`)
                        break

                    case 'multiSelectPopup':
                        value = formData
                            .getAll(`filters[${name}][]`)
                            .map(Number)
                        break

                    default:
                        return
                }

                result[type] ??= { value: {} };
                result[type].value[name] = value;
            });

            result.urlParams = Object.fromEntries(
                new URLSearchParams(window.location.search)
            );

            // this.cachedFilters = result;
            this.onCachedFiltersChange(result)

            localStorage.setItem(
                this.filtersStorageKey,
                JSON.stringify(result)
            );
        },
        resetFiltersHandler() {
            localStorage.removeItem(this.filtersStorageKey)
            // this.cachedFilters = {}
            this.onCachedFiltersChange({})

            // Увеличиваем ключ - этот ключ у каждого компонента фильтров и он конкатенируется с filter.name
            // Это нужно для сброса, чтобы создавался новый компонент (при изменении ключа компонент пересоздаётся),
            // Оставался фильтр открытым, а значения компонентов сбрасывались
            this.filterResetKey++

            router.get(
                window.location.pathname,
                {},
                {
                    preserveState: true,
                    replace: true,
                }
            );
        },
>>>>>>> 24410d295c065df7fa5de92c3a1d27ff552898cb
        openFiltersHandler() {
            this.resourceTableStore.toggleFiltersVisible(this.id)
        },

        changeHandler(filter, value) {
            const filters = {
                ...this.filterValues,
            };

            switch (filter.type) {
                case 'multiSelect':
                case 'multiSelectPopup': {
                    const values = [...(filters[filter.name] ?? [])];

                    const index = values.findIndex(
                        item => String(item) === String(value)
                    );

                    if (index !== -1) {
                        values.splice(index, 1);
                    } else {
                        values.push(value);
                    }

                    filters[filter.name] = values;
                    break;
                }

                default:
                    filters[filter.name] = value;
                    break;
            }

            this.filterValues = filters;
        },

        applyFiltersHandler() {
            this.resourceTableStore.setFilters(this.id, this.filterValues);

            this.httpQuery(this.resourceTableStore.getFilterParams(this.id))
        },

        resetFiltersHandler() {
            this.filterValues = {}
            this.resourceTableStore.resetFilters(this.id)
            this.httpQuery(this.resourceTableStore.getFilterParams(this.id))
        },

        // OTHER
        httpQuery(params) {
            http
                .get(window.location.pathname, {
                    params: {
                        ...params
                    },
                    requestId: this.id
                })
                .then(function(response){
                    this.resourceTableStore.setData(this.id, response.data.data)
                    this.resourceTableStore.setMeta(this.id, response.data.meta)
                    this.resourceTableStore.setLinks(this.id, response.data.links)
                }.bind(this))
        }
    },
};
</script>

<template>
    <div class="table-filters-wrapper">
        <div
            class="table-filters-collapse"
            :class="{ 'opened': resourceTableStore.isFiltersOpen(id) }"
        >
            <div ref="filtersRef" class="table-filters" :class="{ 'opened': resourceTableStore.isFiltersOpen(id) }">
                <div class="min-w-[calc(100%/5-12px)] max-w-[calc(100%/5-12px)] flex-1" v-for="filter in filters">
                    <Filter
                        :type="filter.type"
                        v-bind="preparePropsFromFilter(filter)"
                        :label="filter.label"
                        :on-change="(e, obj, v) => changeHandler(filter, v ?? obj)"
                    />
                </div>
            </div>
        </div>
        <div class="filter-btns">
            <button type="button" @click="resetFiltersHandler" class="filter-btn"  :class="{ filterShow: resourceTableStore.isFiltersOpen(id) }">
                Сбросить
            </button>
            <button class="filter-btn" ref="filtersBtnApply" @click="applyFiltersHandler" :class="{ filterShow: resourceTableStore.isFiltersOpen(id) }">
                Применить
            </button>
            <button type="button" class="filter-showbtn"
            :class="{ active: resourceTableStore.isFiltersOpen(id) }"
            @click="openFiltersHandler">
                <span> фильтры </span>
                <div class="filter-btn-item-icon">
                    <Ico type="chevron-down" />
                </div>
            </button>
        </div>
    </div>
</template>

<style lang="sass" scoped>
.table-filters-wrapper
    width: 100%
    height: 100%
    position: relative

    .table-filters-collapse
        display: grid
        grid-template-rows: 0fr
        transition: grid-template-rows .3s ease
        overflow: hidden

        &.opened
            grid-template-rows: 1fr
            overflow: visible

    :deep(.table-filters)
        display: flex
        flex-wrap: wrap
        align-items: center
        gap: 12px

        min-height: 0
        opacity: 0
        padding-bottom: 0

        transition: opacity .3s ease, padding-bottom .3s ease, padding-top .3s ease

    .table-filters-collapse.opened
        :deep(.table-filters)
            opacity: 1
            padding-bottom: 8px

    :deep(.filter-item)
        position: relative
        display: flex
        align-items: center

        height: 32px
        gap: 6px
        padding: 6px 10px
        border-radius: 14px
        background: whitesmoke
        transition: .2s ease

        &:hover
            background: lightgray
            cursor: pointer
            color: black
            .filter-item-icon
                color: black
                transform: rotate(180deg)
            .filter-item-content
                display: flex

        .filter-item-icon
            color: lightgray
            height: 100%
            width: 24px
            transform: rotate(0deg)
            transition: .2s ease

    .filter-btns
        display: flex
        justify-content: end
        gap: 4px

        :deep(.filter-btn)
            height: 35px
            padding: 8px
            border-radius: 8px
            background: var(--button-background-color)
            color: white
            font-weight: bold
            align-self: flex-end
            transition: .2s ease

            opacity: 0
            visibility: hidden

            &.filterShow
                opacity: 1
                visibility: visible

            &:hover
                background: var(--button-background-color-hover)
                cursor: pointer

        :deep(.filter-showbtn)
            display: flex
            justify-content: center
            gap: 6px
            height: 35px
            padding: 8px
            border-radius: 8px
            background: var(--button-background-color)
            color: white
            align-self: flex-end
            transition: .2s ease
            font-weight: bold

            &:hover
                background: var(--button-background-color-hover)
                cursor: pointer

            &.active
                .filter-btn-item-icon
                    transform: rotate(540deg)

            .filter-btn-item-icon
                height: 100%
                width: fit-content
                transition: .2s ease
                transform: rotate(0deg)
</style>
