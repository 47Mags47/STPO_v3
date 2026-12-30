<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,

    components: {
        ResourceForm:       defineAsyncComponent(() => import('./types/ResourceForm.vue')),
        SelectDivisionForm: defineAsyncComponent(() => import('./types/selectDivision/SelectDivisionForm.vue')),
    },

    props: {
        type: {
            type: String,
            default: 'resource'
        }
    },
}
</script>

<template>
    <ResourceForm        v-if=     "type === 'resource'" v-bind="$attrs">
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </ResourceForm>

    <SelectDivisionForm  v-else-if="type === 'selectDivision'"  v-bind="$attrs">
        <template
            v-for="(_, name) in $slots"
            :key="name"
            #[name]="slotProps"
        >
            <slot :name="name" v-bind="slotProps ?? {}" />
        </template>
    </SelectDivisionForm>
</template>
