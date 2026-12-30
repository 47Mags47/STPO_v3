<script>
import Input from '../../../Input.vue';
import Ico from '../../../../other/Ico.vue';

export default {
    components: {
        Input,
        Ico
    },

    props: {
        isOpen: {
            Type: Boolean,
            default: false
        }
    },

    data() {
        return {
            localIsOpen: null
        }
    },

    // HACK переделать
    methods: {
        inputClickHandler() {
            this.localIsOpen = !this.localIsOpen
        },
        closeClickHandler() {
            this.localIsOpen = false
        }
    },

    watch: {
        isOpen: {
            handler(val) {
                this.localIsOpen = val ?? false
            },
            immediate: true
        }
    }
}
</script>

<template>
    <Input
        type="date"
        isFilter
        :is-open="localIsOpen"
        :on-close="closeClickHandler"
        :on-input-click="inputClickHandler"
    />
</template>

<style lang="sass" scoped>
</style>
