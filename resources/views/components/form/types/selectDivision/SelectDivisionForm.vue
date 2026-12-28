<script>
import FormItem     from '../components/FormItem.vue'
import VerticalForm from '../components/VerticalForm.vue'
import DivisionItem from './DivisionItem.vue'

export default {
    components: {
        FormItem,
        VerticalForm,
        DivisionItem
    },
    props: {
        divisions: {
            type: Array,
            default: []
        },

        clickHandler: {
            type: Function,
            default: () => {}
        }
    }
}
</script>

<template>
    <VerticalForm>
        <template #header>
            <div v-if="'header' in $slots">
                <slot name="header" />
            </div>
            <div v-else>
                <span class="text-2xl!"> Выберите организацию </span>
            </div>
        </template>

        <template #content>
            <DivisionItem
                v-for="division in divisions"
                :division="division"
                :clickHandler
            />
        </template>
    </VerticalForm>
</template>

<style lang="sass" scoped>
.form-container
    overflow-y: auto
    @include scroll()
</style>
