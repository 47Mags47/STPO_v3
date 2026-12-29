<script>
import BaseInput from "../Baseinput.vue";

export default {
    components: {
        BaseInput,
    },

    props: {
        checked: {
            type: [Number, String, Boolean],
            default: false
        },

        value: {
            type: [Number, String],
            default: null
        },

        onChange: {
            type: Function,
            default: () => {}
        }
    },

    methods: {
        changeHandler(e, v) {
            this.onChange(e, e.target.checked ? v : null)
        }
    },

    computed: {
        formattedChecked() {
            if (typeof this.checked === 'boolean')
                return this.checked
            else if (typeof this.checked === 'number')
                return Boolean(this.checked)
            else if (typeof this.checked === 'string')
                return Boolean(Number(this.checked))

            return false
        },
    },
};
</script>

<template>
    <BaseInput
        v-bind="$attrs"
        :on-change="changeHandler"
        :checked="formattedChecked"
        :value
        type="checkbox"
    />
</template>

<style lang="sass" scoped>
.base-input[type="checkbox"]
    appearance: none
    -webkit-appearance: none
    width: 20px
    height: 20px
    border: var(--border)
    border-radius: $border-radius
    cursor: pointer
    position: relative
    padding: 0
    flex-shrink: 0

    &:checked
        background-color: var(--checkbox-on-background)

    &:checked::after
        content: ""
        position: absolute
        left: 50%
        top: 45%
        width: 6px
        height: 12px
        border: solid #fff
        border-width: 0 2px 2px 0
        transform: translate(-50%, -50%) rotate(45deg)
</style>
