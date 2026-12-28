<script>
import { toRaw } from 'vue';
import BaseSelectPopup from '../BaseSelectPopup.vue';

export default {
    components: {
        BaseSelectPopup,
    },

    props: {
        // INPUT
        labelKey: {
            type: String,
            default: 'name'
        },
        valueKey: {
            type: String,
            default: 'id'
        },
        value: {
            type: Array,
            default: []
        },
        placeholder: {
            type: String,
            default: 'Выбрано:'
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

    data() {
        return {
            localValue: null,
        }
    },

    methods: {
        changeOptionHandler(e, option) {
            const value = String(Object.get(option, this.valueKey))

            if (this.localValue.includes(value))
                this.localValue = this.localValue.filter(optionValue => optionValue !== value)
            else
                this.localValue.push(value)

            this.onChange(e, option, value)
        },
        clearHandler(event) {
            this.localValue = []
            this.onClear(event)
        }
    },

    watch: {
        value: {
            handler(val) {
                if (Array.isArray(val))
                    this.localValue = structuredClone(toRaw(val ?? [])).map(String)
                else
                    this.localValue = []
            },
            immediate: true,
            deep: true
        }
    },

    computed: {
        placeholderValue() {
            return `${this.placeholder} ${this.localValue.length}`
        }
    }
}
</script>

<template>
    <BaseSelectPopup
        type="multi"
        :value="localValue"
        :placeholder="placeholderValue"
        :on-change="changeOptionHandler"
        :on-clear="clearHandler"
    />
</template>

<style lang="sass" scoped>
</style>
