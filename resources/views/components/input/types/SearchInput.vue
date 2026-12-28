<script>
import BaseInput from "../Baseinput.vue";
import Pashalka from '../../other/pashalki/Pashalka.vue'

export default {
    components: {
        BaseInput,
        Pashalka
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
            isMeteorVisible: false,
            isKittyVisible: false,
            isInfectionVisible: false,
        };
    },

    methods: {
        inputHandler(event) {
            this.localValue = event.target.value;

            if(this.localValue.trim().toLowerCase() === 'метеор')
                this.isMeteorVisible = true
            if(this.localValue.trim().toLowerCase() === 'инфекция')
                this.isInfectionVisible = true
            if(this.localValue.trim().toLowerCase() === 'мяу')
                this.isKittyVisible = true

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

        <Pashalka type="meteor"     v-if="isMeteorVisible"      :onFinish="() => isMeteorVisible    = false"/>
        <Pashalka type="infection"  v-if="isInfectionVisible"   :onFinish="() => isInfectionVisible = false"/>
        <Pashalka type="kitty"      v-if="isKittyVisible"       :onFinish="() => isKittyVisible     = false"/>
    </div>
</template>

<style lang="sass" scoped>
</style>
