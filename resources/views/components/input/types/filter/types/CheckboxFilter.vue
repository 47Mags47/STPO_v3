<script>
import Input from '../../../Input.vue';

export default {
    inheritAttrs: false,

    components: {
        Input
    },

    props:{
        name: {
            type: String,
            default: null,
        },
        checked: {
            type: Boolean,
            default: false
        },
        label: {
            type: String,
            default: null,
        },

        // HANDLERS
        onChange: {
            type: Function,
            default: () => {}
        }
    },
    data() {
        return {
            isChecked: false
        }
    },
    methods: {
        checkboxChangeHandler(e, v) {
            this.isChecked = e.target.checked

            this.onChange(e, v)
        }
    },

    watch: {
        checked: {
            handler(val) {
                if (typeof val === 'boolean')
                    this.isChecked = val
                else if (typeof val === 'number')
                    this.isChecked = Boolean(val)
                else if (typeof val === 'string')
                    this.isChecked = Boolean(Number(val))

                else this.isChecked = val ?? false
            },
            immediate: true,
        },
    }
}
</script>

<template>
    <label class="checkbox-container" :class="{ 'active': isChecked }">
        <Input
            type="checkbox"
            hidden
            v-bind="$attrs"
            :on-change="checkboxChangeHandler"
            :checked="isChecked"
        />
        <span> {{ label }} </span>
    </label>
</template>

<style lang="sass" scoped>
.checkbox-container
    display: flex
    cursor: pointer
    padding: 7px

    @include input()

    &.active
        background-color: var(--button-background-color)
        span
            color: white

    &:hover
        background-color: var(--button-background-color)
        span
            color: white
</style>
