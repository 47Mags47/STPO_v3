<script>
import BaseSelect from '../BaseSelect.vue';
import Input from '../../../Input.vue';
import { toRaw } from 'vue';

export default {
    components: {
        BaseSelect,
        Input,
    },

    data() {
        return {
            localValue: []
        }
    },

    props: {
        // INPUT
        value: {
            type: Array,
            default: () => ([])
        },
        labelKey: {
            type: String,
            default: 'name'
        },
        valueKey: {
            type: String,
            default: "id",
        },

        // HANDLERS
        onChange: {
            type: Function,
            default: () => {}
        },
        onClear: {
            type: Function,
            default: () => {}
        },
    },

    methods: {
        changeHandler(event, option, value) {
            if (this.localValue?.includes(value))
                this.localValue = this.localValue?.filter(item => item !== value)
            else
                this.localValue?.push(value)

            this.onChange(event, option, value)
        },

        clearHandler(event) {
            this.localValue = []

            this.onClear(event)
        }
    },

    watch: {
        value: {
            handler(val) {
                this.localValue = structuredClone(toRaw(val ?? []))
                console.log(val)
            },
            immediate: true
        },
    },
}
</script>

<template>
    <BaseSelect
        type="multi"
        :value="localValue"
        :label-key
        :value-key
        :on-change="changeHandler"
        :on-clear="clearHandler"
    />
</template>
