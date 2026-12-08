<script>
import { DateTime } from "luxon";
import Ico from "../../../../Ico.vue";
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
    <div class="date-input-wrapper" @click.stop="onInputClick">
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

        <button v-if="hasClear && localValue" @click.stop.prevent="onClear">
            <Ico class="x-ico" type="x" />
        </button>

        <div class="ico-wrapper w-[16px] mr-2! cursor-pointer shrink-0">
            <Ico type="calendar" class="ico-wrapper" @click.stop="onPopupClick" />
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

    .date-input-container
        position: relative
        width: 100%

        .custom-date-input
            display: block
            border: 0
            padding: 0

    .calendar-icon
        position: absolute
        right: 12px
        top: 50%
        transform: translateY(-50%)
        color: #6b7280
        cursor: pointer
        display: flex
        align-items: center
        justify-content: center
</style>
