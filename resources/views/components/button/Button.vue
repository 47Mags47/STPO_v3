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
            default: 'blue'
        }
    },
}
</script>

<template>
    <MainButton v-if="type === 'main'"      v-bind="$attrs"> <slot /> </MainButton>
    <RedButton  v-if="type === 'red'"       v-bind="$attrs"> <slot /> </RedButton>
</template>
