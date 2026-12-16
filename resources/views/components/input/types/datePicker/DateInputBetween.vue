<script>
import { DateTime } from "luxon";
import Ico from "../../../other/Ico.vue";
import DateInputPopup from './DateInputPopup.vue'
import Baseinput from "../../Baseinput.vue";

export default {
    components: {
        Baseinput,
        DateInputPopup,
        Ico
    },
    props: {
        // Input
        name: {
            type: String,
            default: null
        },
        value: {
            type: [Object, String]
        },

        // Functions
        checkValid: {
            type: Function,
            default: (day) => true
        },
        startInterval: {
            type: [Object, String],
            default: null
        },
        endInterval: {
            type: [Object, String],
            default: null
        },

        // Handlers
        onFromChange: {
            type: Function,
            default: () => {}
        },
        onToChange: {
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
        isRange: {
            type: Boolean,
            default: false,
        },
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
            // HACK добавить валидацию формата даты
            localValueFrom: this.value?.from !== null
                ? this.value?.from
                : null,

            localValueTo: this.value?.to !== null
                ? this.value?.to
                : null,
        };
    },
    methods: {
        fromChangeHandler(e) {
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

            this.localValueFrom = value
            this.onFromChange(e, value)
        },
        toChangeHandler(e) {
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

            this.localValueTo = value
            this.onToChange(e, value)
        },
    },

    watch: {
        value: {
            handler(val) {
                this.localValueFrom = val?.from ?? null
                this.localValueTo = val?.to ?? null
            },
            immediate: true
        }
    },
}
</script>

<template>
    <div
        class="date-input-between-wrapper"
        :class="{ 'filter': isFilter}"
        @click.stop="onInputClick"
    >
        <div class="date-input-wrapper-from flex items-center">
            <Baseinput
                :type="mode"
                class="custom-date-input"
                :name="`${name}[from]`"
                :value="localValueFrom"
                :on-change="fromChangeHandler"
                @blur="fromChangeHandler"
            />

            <div class="overlay absolute right-0 h-full w-[22px] bg-(--background-color)"></div>
        </div>

        <div class="date-input-wrapper-to flex items-center">
            <Baseinput
                :type="mode"
                class="custom-date-input"
                :name="`${name}[to]`"
                :value="localValueTo"
                :on-change="toChangeHandler"
                @blur="toChangeHandler"
            />

            <div
                class="overlay absolute right-0 h-full bg-(--background-color) w-[22px]"
            ></div>
        </div>

        <div class="flex gap-2 items-center">
            <button v-if="hasClear && ( localValueFrom || localValueTo )" @click.stop.prevent="onClear">
                <Ico class="x-ico" type="x" />
            </button>

            <div class="ico-wrapper w-[16px] cursor-pointer shrink-0">
                <Ico type="calendar" class="ico" @click.stop="onPopupClick" />
            </div>
        </div>
    </div>
</template>

<style lang="sass" scoped>
.date-input-between-wrapper
    @include input()

    position: relative
    display: flex
    width: 100%
    padding: 4px 12px

    .overlay
        transition: background-color .5s ease
    .ico, .x-ico
        transition: color .5s ease

    &.filter
        cursor: pointer
        transition: background-color .5s ease

        .ico-wrapper
            display: none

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

    .date-input-wrapper-from
        height: 100%
        position: relative
        width: 8rem

        .custom-date-input
            display: block
            padding: 0
            border: 0
            height: 100%

    .date-input-wrapper-to
        flex: 1
        height: 100%
        position: relative
        min-width: 0

        .custom-date-input
            display: block
            padding: 0
            border: 0
            height: 100%
</style>
