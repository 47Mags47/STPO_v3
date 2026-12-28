<script>
import BaseButton from "../BaseButton.vue";

export default {
    components: {
        BaseButton,
    },
};
</script>

<template>
    <BaseButton class="red">
        <template v-for="(_, name) in $slots" #[name]="slotData">
            <slot :name="name" v-bind="slotData || {}" />
        </template>
    </BaseButton>
</template>

<style lang="sass" scoped>
button.red
    background: var(--danger-button-background-color)
    &:hover, &.active
        background: var(--danger-button-background-color-hover)
        box-shadow: var(--danger-button-shadow)
</style>
