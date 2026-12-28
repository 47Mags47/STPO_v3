<script>
import Input from '../../../Input.vue';

export default {
    components: {
        Input
    },

    props: {
        label: {
            type: String,
            default: null
        },
        onChange: {
            type: Function,
            default: () => {}
        },
        value: {
            type: Object,
            default: () => ({from: null, to: null})
        }
    },

    data() {
        return {
            isOpen: false,
            localValue: {},
        }
    },

    methods: {
        inputClickHandler(e) {
            this.isOpen = !this.isOpen
        },
        inputCloseHandler(e) {
            this.isOpen = false
        },
        changeHandler(e, v) {
            this.localValue = v

            this.onChange(e, this.localValue)
        }
    },

    computed: {
        labelValue() {
            if (this.label === null)
                return

            let label = this.label

            if(this.localValue.from || this.localValue.to)
                label = label + ':'

            if (this.localValue.from)
                label = label + ' от ' + this.localValue.from

            if (this.localValue.to)
                label = label + ' до ' + this.localValue.to

            return label
        }
    },

    watch: {
        isOpen(open) {
            if (!open) return;

            const input = this.$refs.input;
            if (!input) return;

            const inputRect = input.getBoundingClientRect();

            this.isOpenUp = inputRect.bottom + 300 > window.innerHeight;
        },

        value: {
            immediate: true,
            handler(val) {
                this.localValue = {...val}
            }
        }
    },
}
</script>

<template>
    <div
        class="number-between-filter-wrapper"
        :class="{'active': isOpen}"
        @click.stop="inputClickHandler"
    >
        <span class="number-between-filter-label">
            {{ labelValue }}
        </span>
        <Transition name="dropdown">
            <div
                v-show="isOpen"
                class="input-dropdown"
                v-outsideClick="inputCloseHandler"
                @click.stop
            >
                <Input type="numberBetween" :value :on-change="changeHandler" v-bind="$attrs"/>
            </div>
        </Transition>
    </div>
</template>

<style lang="sass" scoped>
.number-between-filter-wrapper
    @include input()
    overflow: visible
    position: relative
    cursor: pointer

    &.active
        background-color: var(--button-background-color)

        border-radius: $border-radius $border-radius 0 0

        .number-between-filter-label
            color: white

    &:hover
        background-color: var(--button-background-color)
        .number-between-filter-label
            color: white

    .input-dropdown
        position: absolute
        top: 100%
        left: 0
        overflow: hidden

        display: flex
        flex-direction: column

        width: 100%
        max-height: 160px

        z-index: 10

        background: var(--background-color)

        border: var(--border)

.number-between-filter-wrapper

    .dropdown-enter-from,
    .dropdown-leave-to
        max-height: 0

    .dropdown-enter-to,
    .dropdown-leave-from
        max-height: 160px
</style>
