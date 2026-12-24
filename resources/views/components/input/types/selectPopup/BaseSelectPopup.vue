<script>
import Baseinput from '../../Baseinput.vue';
import BasePopup from '../../../popup/BasePopup.vue';
import Popup from './Popup.vue';
import Button from '../../../button/Button.vue';
import Ico from '../../../other/Ico.vue';

export default {
    components: {
        Baseinput,
        BasePopup,
        Button,
        Popup,
        Ico,
    },

    props: {
        // INPUT
        hidden: {
            type: Boolean,
            default: false
        },
        name: {
            type: String,
            default: null
        },
        readonly: {
            type: Boolean,
            default: false
        },
        disabled: {
            type: Boolean,
            default: false
        },
        value: {
            type: [Array, Number],
            default: null,
        },
        placeholder: {
            type: String,
            default: 'Выбрано:'
        },

        // HANDLERS
        onClick: {
            type: Function,
            default: () => {}
        },
        onClose: {
            type: Function,
            default: () => {}
        },
        onClear: {
            type: Function,
            default: () => {}
        },
        onChange: {
            type: Function,
            default: () => {}
        },

        // OTHER
        isFilter: {
            type: Boolean,
            default: false
        },
        isOpen: {
            type: Boolean,
            default: false
        },
        hasClear: {
            type: Boolean,
            default: false
        },
        icoButton: {
            type: String,
            default: 'book-text'
        },
        type: {
            type: String,
            default: 'multi'
        }
    },

    data() {
        return {
            localIsOpen: null
        }
    },

    methods: {
        openClickHandler(e) {
            this.localIsOpen = !this.localIsOpen

            console.log(e)
            this.onClick(e)
        },

        closeClickHandler(e) {
            this.localIsOpen = false

            this.onClose(e)
        },

        clearHandler(event) {
            this.onClear(event)
        },

        changeHandler(e, row) {
            if (this.type === 'single') {
                this.closeClickHandler(e)
                this.onChange(e, row)
            }
            else if (this.type === 'multi')
                this.onChange(e, row)
        }
    },

    watch: {
        isOpen: {
            handler(val) {
                this.localIsOpen = val
            },
            immediate: true
        }
    },

    computed: {
        isClearVisible() {
            if(Array.isArray(this.value))
                return this.value.length !== 0 && this.hasClear
            else
                return this.value && this.hasClear
        }
    }
}
</script>

<template>
    <div class="base-select-popup-wrapper">
        <div class="base-select-popup-input-container">
            <slot name="input" />

            <template v-if="!('input' in $slots)">
                <div
                    class="base-select-popup-input"
                    :class="{ 'filter': isFilter }"
                    @click.stop="isFilter ? openClickHandler($event) : null"
                >
                    <span> {{ placeholder }}</span>
                    <button v-if="isClearVisible" @click.stop.prevent="clearHandler">
                        <Ico class="x-ico" type="x" />
                    </button>
                </div>

                <template v-if="Array.isArray(value)">
                    <input v-for="val in value" type="hidden" :name="`${name}[]`" :value="val" />
                </template>
                <template v-if="Number.isInteger(value)">
                    <input type="hidden" :name="`${name}`" :value />
                </template>

                <Button v-if="!isFilter" type="main" @click.stop="openClickHandler" :disabled>
                    <Ico :type="icoButton" />
                </Button>
            </template>
        </div>

        <Transition name="popup">
            <BasePopup
                v-if="localIsOpen"
                size="70%"
                :on-close="closeClickHandler"
            >
                <Popup
                    v-bind="$attrs"
                    :name
                    :value
                    :on-change="changeHandler"
                />
            </BasePopup>
        </Transition>
    </div>
</template>

<style lang="sass" scoped>
.base-select-popup-input-container
    display: flex
    gap: 5px

    height: 35px

    .base-select-popup-input
        @include input()

        justify-content: space-between

        button
            cursor: pointer
            padding: 0
            .x-ico
                height: 100%
                width: 20px
                flex-shrink: 0
                color: var(--color-red-400)
                transition: color .5s ease

            &:hover
                .x-ico
                    color: var(--color-red-300)

        &.filter
            cursor: pointer
            transition: background-color .5s ease, color .5s ease
            &:hover
                background-color: var(--menu-background-color)
                color: white

    :deep(.blue-button)
        width: 35px
</style>
