<script>
export default {
    props: {
        class: {
            type: String,
            default: null,
        },
        color: {
            type: String,
            default: null,
        },
        text: {
            type: String,
            default: null
        },
        active: {
            type: Boolean,
            default: false,
        },
        disabled: {
            type: Boolean,
            default: false
        },
        // IS
        isSubmit: {
            type: Boolean,
            default: false
        },

        // Actions
        onClick: {
            type: Function,
            default: () => { }
        },
    },
    slots: ["default"],
    computed: {
        getClasses() {
            let classes = {
                button: true,
            };

            if (this.color !== null) classes[`${this.color}-button`] = true;
            if (this.active) classes['active'] = true;

            if (this.class !== null) classes[this.class] = true;
            if (this.disabled) classes['disabled'] = true;

            return classes;
        },
    },
};
</script>

<template>
    <button
        :class="getClasses"
        :type="isSubmit ? 'submit' : 'button'"
        :disabled @click="onClick"
    >
        <slot name="default"/>
        <span v-if="text"> {{ text }} </span>
    </button>
</template>

<style lang="sass" scoped>
.button
    display: flex
    justify-content: center
    align-items: center
    gap: 5px
    width: fit-content

    border: none
    background: none

    padding: 5px

    border-radius: $border-radius

    font-size: 1rem
    font-weight: 600
    color: white

    &.disabled
        cursor: not-allowed
        background: #ccc !important
        &:hover, &.active
            background: #ccc !important
            box-shadow: none !important
    &.ico-button
        width: 35px
        height: 35px
        padding: 8px
</style>
