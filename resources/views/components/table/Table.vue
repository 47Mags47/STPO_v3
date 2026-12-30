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
    <ResourceTable      v-if     ="type === 'main'" v-bind="$attrs" >
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </ResourceTable>

    <ResourceFileTable  v-else-if="type === 'file'" v-bind="$attrs" >
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </ResourceFileTable>
</template>
