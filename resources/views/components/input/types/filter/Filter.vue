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
    <CheckboxFilter           v-if="type === 'checkbox'"           hasClear v-bind="$attrs" />
    <MultiSelectFilter        v-if="type === 'multiSelect'"        hasClear v-bind="$attrs" />
    <MultiSelectPopupFilter   v-if="type === 'multiSelectPopup'"   hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'date'"               hasClear v-bind="$attrs" />
    <DateFilter               v-if="type === 'month'"              hasClear v-bind="$attrs"  mode="month"/>
</template>
