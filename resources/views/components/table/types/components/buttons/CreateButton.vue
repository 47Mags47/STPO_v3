<script>
import Button   from './../../../../button/Button.vue';
import Ico      from '../../../../other/Ico.vue';

export default {
    components: {
        Button,
        Ico,
    },

    props: {
        onClick: {
            type: Function,
            default: () => { console.error('onClick не задан') }
        },
    },
    methods: {
        clickHandler(e) {
            this.onClick(e);
        },
    },
};
</script>

<template>
    <Button
        type="main"
        class="ico-button"
        title="Добавить"
        @click="clickHandler"
    >
        <Ico type="plus" />
    </Button>
</template>
