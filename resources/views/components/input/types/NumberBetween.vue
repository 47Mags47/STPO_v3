<script>
import NumberInput  from './NumberInput.vue'

export default {
    inheritAttrs: false,

    components: {
        NumberInput,
    },

    props: {
        name: {
            type: String,
            default: null
        },
        value: {
            type: Object,
            default: () => ({})
        },

        onChange: {
            type: Function,
            default: () => {}
        }
    },

    data() {
        return {
            localValue: {
                from: null,
                to: null
            }
        }
    },

    methods: {
        changeFromHandler(e, v) {
            this.localValue.from = v === '' ? null : v

            this.onChange(e, this.localValue)
        },
        changeToHandler(e, v) {
            this.localValue.to   = v === '' ? null : v

            this.onChange(e, this.localValue)
        }
    },

    watch: {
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
    }
}
</script>

<template>
    <div class="input-between-wrapper">
        <NumberInput :name="`${name}[from]`" placeholder="от" :value="localValue.from" :on-change="changeFromHandler" v-bind="$attrs"/>
        <span> - </span>
        <NumberInput :name="`${name}[to]`"   placeholder="до" :value="localValue.to"   :on-change="changeToHandler"   v-bind="$attrs"/>
    </div>
</template>

<style lang="sass" scoped>
.input-between-wrapper
    display: flex
    align-items: center
    gap: .3rem
    padding: 5px
</style>
