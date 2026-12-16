<script>
import BaseButton from "../BaseButton.vue";

export default {
    components: {
        BaseButton,
    },
};
</script>

<template>
    <BaseButton>
        <template v-if="'default' in $slots">
            <slot name="default" />
        </template>
    </BaseButton>
</template>

<style lang="sass" scoped>
button
    background: var(--danger-button-background-color)
    &:hover, &.active
        background: var(--danger-button-background-color-hover)
        box-shadow: var(--red-button-shadow)
</style>
