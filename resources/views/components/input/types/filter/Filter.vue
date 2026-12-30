<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,
    components: {
        CheckboxFilter:            defineAsyncComponent(() => import('./types/CheckboxFilter.vue')),
        MultiSelectFilter:         defineAsyncComponent(() => import('./types/MultiSelectFilter.vue')),
        MultiSelectPopupFilter:    defineAsyncComponent(() => import('./types/MultiSelectPopupFilter.vue')),
        DateFilter:                defineAsyncComponent(() => import('./types/DateFilter.vue')),
    },

    props: {
        type: {
            type: String,
            default: 'multiSelect'
        }
    }

    // HACK перенести валидацию типов с ресурсов (form, table) сюда
}
</script>

<template>
    <CheckboxFilter           v-if="type === 'checkboxFilter'"           hasClear v-bind="$attrs" />
    <MultiSelectFilter        v-if="type === 'multiSelectFilter'"        hasClear v-bind="$attrs" />
    <MultiSelectPopupFilter   v-if="type === 'multiSelectPopupFilter'"   hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'dateFilter'"               hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'monthFilter'"              hasClear v-bind="$attrs"  mode="month"/>
</template>
