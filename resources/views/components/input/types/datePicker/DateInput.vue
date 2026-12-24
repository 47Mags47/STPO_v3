<script>
import { DateTime } from "luxon";
import Ico from "../../../other/Ico.vue";
import Baseinput from "../../Baseinput.vue";

export default {
    components: {
        Baseinput,
        Ico,
    },
    props: {
        // Input
        value: {
            type: [Object, String],
            default: null
        },

        // Functions
        startInterval: {
            type: [Object, String],
            default: null
        },
        endInterval: {
            type: [Object, String],
            default: null
        },

        // Handlers
        onChange: {
            type: Function,
            default: () => {}
        },
        onPopupClick: {
            type: Function,
            default: () => {}
        },
        onInputClick: {
            type: Function,
            default: () => {}
        },
        onClear: {
            type: Function,
            default: () => {}
        },

        // OTHER
        isFilter: {
            type: Boolean,
            default: false,
        },
        mode: {
            type: String,
            default: 'date'
        },
        hasClear: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            localValue: this.value !== null ? this.value : null,
        };
    },
    methods: {
        changeHandler(e) {
            const value = e.target.value

            const format = this.mode === 'month' ? 'yyyy-MM' : 'yyyy-MM-dd'
            const luxonDate = DateTime.fromFormat(value, format)

            if(this.startInterval !== null && luxonDate < this.startInterval && /[0-9]{4}-[0-9]{2}-[0-9]{2}/.test(value)){
                alert('Дата выходит за возможный диапазон')
                this.$refs.inputRef.value = this.localValue?.toFormat('yyyy-MM-dd')
                return
            }

            if(this.endInterval !== null && luxonDate > this.endInterval && /[0-9]{4}-[0-9]{2}-[0-9]{2}/.test(value)){
                alert('Дата выходит за возможный диапазон')
                this.$refs.inputRef.value = this.localValue.toFormat('yyyy-MM-dd')
                return
            }

            this.localValue = value
            this.onChange(e, value)
        },
    },

    watch: {
        value: {
            handler(val) {
                this.localValue = val
            },
            immediate: true
        }
    }
}
</script>

<template>
    <div
        class="date-input-wrapper"
        :class="{ 'filter': isFilter}"
        @click.stop="onInputClick"
    >
        <div class="date-input-container flex items-center">
            <Baseinput
                :type="mode"
                v-bind="$attrs"
                class="custom-date-input"
                ref="inputRef"
                :value="localValue"
                :on-change="changeHandler"
                @blur="changeHandler"
            />
            <div class="overlay absolute right-0 h-full w-[22px] bg-(--background-color)"></div>
        </div>

        <div class="flex gap-2 items-center">
            <button v-if="hasClear && localValue" @click.stop.prevent="onClear">
                <Ico class="x-ico" type="x" />
            </button>

            <div class="ico-wrapper w-[16px] cursor-pointer shrink-0">
                <Ico type="calendar" class="ico-wrapper" @click.stop="onPopupClick" />
            </div>
        </div>
    </div>
</template>

<style lang="sass" scoped>
.date-input-wrapper
    @include input()
    position: relative
    display: flex
    align-items: center
    width: 100%
    min-width: 100px

    &.filter
        cursor: pointer
        transition: background-color .5s ease

        .ico-wrapper
            display: none

        .overlay
            transition: background-color .5s ease

        &:hover
            background-color: var(--button-background-color)
            .custom-date-input
                color: white
                cursor: pointer
            .ico
                color: white
            .overlay
                background-color: var(--button-background-color)

    button
        cursor: pointer
        .x-ico
            height: 100%
            width: 20px
            flex-shrink: 0
            color: var(--color-red-400)

        &:hover
            .x-ico
                color: var(--color-red-300)

    .date-input-container
        position: relative
        width: 100%

        .custom-date-input
            display: block
            border: 0
            padding: 0
</style>
