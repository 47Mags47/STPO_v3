<script>
import { DateTime, Interval } from 'luxon';
import BaseSelect from '../BaseSelect.vue'
import Input from '../../../Input.vue';

export default{
    components: {
        BaseSelect,
        Input
    },

    props:{
        // INPUT
        value:{
            type: [Number, String],
            default: null
        },
        placeholder: {
            type: String,
            default: 'Год: '
        },

        // HANDLERS
        onChange: {
            type: Function,
            default: () => {},
        },
        onClear: {
            type: Function,
            default: () => {}
        },
    },

    data(){
        return {
            localValue: null
        }
    },

    methods: {
        changeHandler(event, option, value) {
            this.localValue = Number(value)

            this.onChange(event, option, value)
        },

        clearHandler(event) {
            this.localValue = null

            this.onClear(event)
        }
    },

    computed:{
        yearList(){
            const year = this.localValue ?? DateTime.now().year
            const date = DateTime.fromObject({ year });

            let startInterval = date.startOf('year').minus({'year': 5})
            let endInterval = date.endOf('year').plus({'year': 5})

            return Interval.fromDateTimes(startInterval, endInterval).splitBy({ year: 1 }).map((interval) => ({
                label: interval.start.year,
                value: interval.start.year,
            }))
        },
    },

    watch:{
        value: {
            handler(val) {
                this.localValue = val !== null && val !== '' && val !== undefined
                    ? DateTime.local(Number(val)).year
                    : DateTime.now().year
            },
            immediate: true
        }
    },
}
</script>

<template>
    <BaseSelect
        type="single"
        :options="yearList"
        :value="localValue"
        :placeholder
        labelKey="label"
        valueKey="value"
        :on-change="changeHandler"
        :on-clear="clearHandler"
   />
</template>
