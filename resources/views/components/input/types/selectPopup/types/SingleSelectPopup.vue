<script>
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
            type: Object,
            default: () => ({})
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
            localLabel: '',
        }
    },

    methods: {
        changeOptionHandler(e, option) {
            this.localValue = String(Object.get(option, this.valueKey))
            this.localLabel = Object.get(option, this.labelKey)

            this.onChange(e, option, this.localValue)
        },
        clearHandler(event) {
            this.localValue = []

            this.onClear(event)
        }
    },

    watch: {
        value: {
            handler(val) {
                if (!val)
                    return

                this.localValue = String(Object.get(val, this.valueKey))
                this.localLabel = Object.get(val, this.labelKey) ?? ''
            },
            immediate: true,
            deep: true,
        }
    },

    computed: {
        placeholderValue() {
            return `${this.placeholder} ${this.localLabel}`
        }
    },
}
</script>

<template>
    <BaseSelectPopup
        type="single"
        :value="localValue"
        :placeholder="placeholderValue"
        :on-change="changeOptionHandler"
        :on-clear="clearHandler"
    />
</template>

<style lang="sass" scoped>
</style>
