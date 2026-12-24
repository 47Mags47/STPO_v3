<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,

    components: {
        ResourceTable:      defineAsyncComponent(() => import('./types/ResourceTable/ResourceTable.vue')),
        ResourceFileTable:  defineAsyncComponent(() => import('./types/ResourceFileTable/ResourceFileTable.vue'))
    },

    props: {
        type: {
            type:    String,
            default: 'main'
        }
    }
}
</script>

<template>
    <ResourceTable      v-if     ="type === 'main'" v-bind="$attrs" />
    <ResourceFileTable  v-else-if="type === 'file'" v-bind="$attrs" />
</template>
