<script>
import { DateTime }                 from 'luxon';
import { toRaw }                    from 'vue';
import Input                        from '../../../../input/Input.vue';
import Ico                          from '../../../../other/Ico.vue';
import Button                       from '../../../../button/Button.vue';

export default {
    // Объявлены в ResourceTable
    inject: ['query'],

    components: {
        Button,
        Input,
        Ico,
    },
    props: {
        // DEFAULT
        id: {
            type: String,
            default: () => window.location.pathname
        },
        filters: {
            type: Array,
            default: () => []
        },
        filtersValues: {
            type: Object,
            default: () => ({})
        },
        url: {
            type: String,
            default: () => window.location.pathname
        },
    },

    data() {
        return {
            localFiltersValues: {},
            isOpen: false
        }
    },

    methods: {
        preparePropsFromFilter(filter) {
            const { type, label, ...rest } = filter
            const filterValue = this.localFiltersValues[filter.name] ?? null

            if (type === 'checkboxFilter')
                rest.checked = (filterValue || rest.value) ? true : false

            rest.value = filterValue ?? rest.value ?? null

            return rest;
        },

        // HANDLERS
        openFiltersHandler() {
            this.isOpen = !this.isOpen
        },

        changeHandler(filter, value) {
            const filters = {...this.localFiltersValues};

            switch (filter.type) {
                case 'multiSelectFilter':
                case 'multiSelectPopupFilter': {
                    const values = [...(filters[filter.name] ?? [])];

                    const index = values.findIndex(
                        item => String(item) === String(value)
                    );

                    if (index !== -1) values.splice(index, 1);
                    else values.push(value);

                    filters[filter.name] = values;
                    break;
                }

                case 'dateFilter': {
                    if (filter.isRange) {
                        filters[filter.name] = {
                            from: value?.from
                                ? DateTime.fromJSDate(value.from).toISODate()
                                : null,
                            to: value?.to
                                ? DateTime.fromJSDate(value.to).toISODate()
                                : null,
                        };
                    } else {
                        filters[filter.name] = value
                            ? DateTime.fromJSDate(value).toISODate()
                            : null;
                    }
                    break;
                }

                case 'monthFilter':
                    if (!value)
                        break

                    const year  = value.getFullYear()
                    const month = ('0' + (value.getMonth() + 1)).slice(-2)

                    filters[filter.name] = `${year}-${month}`
                    break

                case 'numberBetweenFilter':
                    if (!value.from)
                        delete value.from
                    if (!value.to)
                        delete value.to

                    filters[filter.name] = {...value}
                    break

                default:
                    filters[filter.name] = value

                    if (!filters[filter.name])
                        delete filters[filter.name]
            }

            this.localFiltersValues = {...filters}
        },

        applyFiltersHandler() {
            const isEmpty = value => {
                if (value == null || value === '') return true;

                if (Array.isArray(value)) {
                    return value.length === 0 || value.every(isEmpty);
                }

                if (typeof value === 'object') {
                    return Object.values(value).every(isEmpty);
                }

                return false;
            };

            const filters = Object.values(this.localFiltersValues).every(isEmpty)
                ? null
                : this.localFiltersValues

            this.query({
                filters,
                page: 1,
            })
        },

        resetFiltersHandler() {
            this.localFiltersValues = {}
            this.query({
                filters: null,
                page: 1,
                search: '',
                sort: null
            }, false)
        },

        clearHandler(event, filter) {
            delete this.localFiltersValues[filter.name]
        },
    },

    computed: {
        visibleFilters() {
            return this.filters.filter(filter => filter.isVisible !== false)
        }
    },

    watch: {
        filtersValues: {
            deep: true,
            immediate: true,
            handler(val) {
                this.localFiltersValues = structuredClone(toRaw(val))
            }
        }
    },
};
</script>

<template>
    <div class="table-filters-wrapper">
        <div
            class="table-filters-collapse"
            :class="{ 'opened': isOpen }"
        >
            <div class="table-filters" :class="{ 'opened': isOpen }">
                <div class="min-w-[calc(100%/5-12px)] max-w-[calc(100%/5-12px)] flex-1" v-for="filter in visibleFilters">
                    <Input
                        :type="filter.type"
                        v-bind="preparePropsFromFilter(filter)"
                        :label="filter.label"
                        :on-change="(e, obj, v) => changeHandler(filter, v ?? obj)"
                        :on-clear="(e) => clearHandler(e, filter)"
                    />
                </div>
            </div>
        </div>
        <div class="filter-btns">
            <Button type="main" @click="resetFiltersHandler" class="filter-btn"  :class="{ filterShow: isOpen }">
                Сбросить
            </Button>
            <Button type="main" class="filter-btn" ref="filtersBtnApply" @click="applyFiltersHandler" :class="{ filterShow: isOpen }">
                Применить
            </Button>
            <Button type="main" class="filter-showbtn"
            :class="{ active: isOpen }"
            @click="openFiltersHandler">
                <span> фильтры </span>
                <div class="filter-btn-item-icon">
                    <Ico type="chevron-down" />
                </div>
            </Button>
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

    .table-filters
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
            width: 120px
            opacity: 0
            pointer-events: none

            &.filterShow
                opacity: 1
                pointer-events: auto

        :deep(.filter-showbtn)
            width: 120px

            &.active
                .filter-btn-item-icon
                    transform: rotate(540deg)

            .filter-btn-item-icon
                height: 100%
                width: fit-content
                transition: .2s ease
                transform: rotate(0deg)
</style>
