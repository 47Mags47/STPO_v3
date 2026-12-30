<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,

    components: {
        MainButton: defineAsyncComponent(() => import('./types/MainButton.vue')),
        RedButton:  defineAsyncComponent(() => import('./types/RedButton.vue')),
    },

    props: {
        type: {
            type: String,
            default: 'main'
        }
    },
}
</script>

<template>
    <MainButton v-if="type === 'main'" v-bind="$attrs">
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </MainButton>

    <RedButton v-else-if="type === 'red'" v-bind="$attrs">
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </RedButton>
</template>
