<script>
import BaseButton from "../BaseButton.vue";

export default {
    components: {
        BaseButton,
    },
};
</script>

<template>
    <BaseButton class="main">
        <template v-for="(_, name) in $slots" #[name]="slotData">
            <slot :name="name" v-bind="slotData || {}" />
        </template>
    </BaseButton>
</template>

<style lang="sass" scoped>
button.main
    background: var(--button-background-color)
    &:hover, &.active
        background: var(--button-background-color-hover)
        box-shadow: var(--button-shadow)
</style>
