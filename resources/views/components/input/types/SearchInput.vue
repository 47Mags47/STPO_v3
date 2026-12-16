<script>
import BaseInput from "../Baseinput.vue";

export default {
    components: {
        BaseInput,
    },

    props: {
        placeholder: {
            type: String,
            default: 'Поиск..',
        },
        value: {
            type: String,
            default: ''
        },
        onInput: {
            type: Function,
            default: () => {}
        },
    },

    data() {
        return {
            localValue: null,
        };
    },

    methods: {
        inputHandler(event) {
            this.localValue = event.target.value;

            this.onInput(event)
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
};
</script>

<template>
    <div class="search-input-wrapper">
        <BaseInput
            type="search"
            v-bind="$attrs"
            :placeholder
            :value="localValue"
            :on-input="inputHandler"
        />
    </div>
</template>

<style lang="sass" scoped>
</style>
