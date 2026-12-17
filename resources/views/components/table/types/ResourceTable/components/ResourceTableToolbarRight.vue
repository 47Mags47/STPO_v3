<script>
import Input            from '../../../../input/Input.vue';
import Button           from '../../../../button/Button.vue';
import Ico              from '../../../../other/Ico.vue';
import CreateButton     from '../../components/buttons/CreateButton.vue';

export default {
    components: {
        Input,
        Button,
        CreateButton,
        Ico,
    },
    props: {
        actions: {
            type: Array,
            default: () => [],
        },
        hasCreateButton: {
            type: Boolean,
            default: false,
        },

        // HANDLERS
        onCreate: {
            type: Function,
            default: () => {}
        }
    }
};
</script>

<template>
    <div class="toolbar-right-wrapper">
        <div class="resource-table-actions-container">
            <slot name="actions" />
            <template v-for="action in actions">
                <Button
                    v-if="action.color === undefined || action.color === 'blue'"
                    type="main"
                    :onClick="action.onClick"
                >
                    <Ico :type="action.ico" />
                </Button>
                <Button
                    v-if="action.color === 'red'"
                    type="red"
                    :onClick="action.onClick"
                >
                    <Ico :type="action.ico" />
                </Button>
            </template>
            <CreateButton v-if="hasCreateButton" @click="onCreate" />
        </div>
    </div>
</template>

<style lang="sass" scoped>
.toolbar-right-wrapper
    width: 100%
    height: 100%
    display: flex
    align-items: center
    justify-content: end

    .resource-table-actions-container
        display: flex
        gap: 10px
        .button
            padding: 9px
            width: 35px
            height: 35px
</style>
