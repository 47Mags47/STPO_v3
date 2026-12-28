<script>
import BaseSelect from "../BaseSelect.vue";
import Input from '../../../Input.vue';

export default {
    components: {
        BaseSelect,
        Input,
    },

    props: {
        // INPUT
        value: {
            type: [String, Number],
            default: null,
        },
        labelKey: {
            type: String,
            default: "name",
        },
        valueKey: {
            type: String,
            default: "id",
        },

        // HANDLERS
        onChange: {
            type: Function,
            default: () => {},
        },
        onClear: {
            type: Function,
            default: () => {},
        },
    },

    data() {
        return {
            isOpen: false,
            localValue: null,
        };
    },

    methods: {
        changeHandler(event, option, value) {
            this.localValue = String(value)

            this.onChange(event, option, this.localValue)
        },

        clearHandler(event) {
            this.localValue = null

            this.onClear(event)
        }
    },

    watch: {
        value: {
            handler(val) {
                if (!val) {
                    this.localValue = null
                    return
                }

                this.localValue = String(val)
            },
            immediate: true
        },
    },
};
</script>

<template>
    <BaseSelect
        type="single"
        :value="localValue"
        :label-key
        :value-key
        :on-change="changeHandler"
        :on-clear="clearHandler"
    />
</template>
