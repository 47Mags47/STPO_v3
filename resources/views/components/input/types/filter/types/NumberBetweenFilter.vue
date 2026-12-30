<script>
import Input from '../../../Input.vue';
import Ico   from '../../../../other/Ico.vue'

export default {
    components: {
        Input,
        Ico
    },

    props: {
        label: {
            type: String,
            default: null
        },
        value: {
            type: Object,
            default: () => ({from: null, to: null})
        },

        hasClear: {
            type: Boolean,
            default: false
        },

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
            if (Number(v.from) > Number(v.to)) {
                this.localValue.from = v.to
                this.localValue.to = v.from
            }
            else
                this.localValue = {...v}

            this.onChange(e, this.localValue)
        },
        clearHandler(e) {
            this.localValue = {}

            this.onClear(e, this.localValue)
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
        },

        isClearVisible() {
            return this.hasClear && (this.localValue.from || this.localValue.to)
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
                if (val && Number(val.from) > Number(val.to)) {
                    this.localValue.from = val.to
                    this.localValue.to = val.from
                }
                else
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

        <button v-if="isClearVisible" class="x-button" @click.stop.prevent="clearHandler">
            <Ico class="x-ico" type="x" />
        </button>

        <Transition name="dropdown">
            <div
                v-show="isOpen"
                class="input-dropdown"
                v-outsideClick="inputCloseHandler"
                @click.stop
            >
                <Input type="numberBetween" :value="localValue" :on-change="changeHandler" v-bind="$attrs"/>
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
    display: flex
    align-items: center
    justify-content: space-between

    .x-button
        cursor: pointer
        &:hover
            .x-ico
                color: var(--color-red-300)
        .x-ico
            color: var(--color-red-400)
            height: 100%
            width: 20px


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
