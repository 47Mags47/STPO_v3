<script>
import Button from '../button/Button.vue';
import Ico from '../other/Ico.vue';

export default {
    components: {
        Button,
        Ico
    },

    props: {
        onClose: {
            type: Function,
            default: () => {}
        },
        onFullScreen: {
            type: Function,
            default: () => {}
        },

        isDragging: {
            type: Boolean,
            default: false
        },
        isFullScreen: {
            type: Boolean,
            default: false
        },

        hasResize: {
            type: Boolean,
            default: true
        }
    },
}
</script>

<template>
    <div
        ref="popupHeader"
        class="popup-header w-full min-h-[40px] h-[40px] cursor-grab bg-(--header-background-color) flex gap-3 items-center justify-end px-3!"
        :class="{ 'cursor-grabbing': isDragging }"
        @dblclick.stop="onFullScreen"
    >
        <Button
            v-if="hasResize"
            type="main"
            class="resize-button"
            @mousedown.stop
            @click.stop="onFullScreen"
        >
                <Ico :type=" isFullScreen ? 'minimize' : 'maximize'"/>
        </Button>

        <Button
            type="red"
            class="x-button"
            @mousedown.stop
            @click.stop="onClose"
        >
            <span class="text-white font-bold select-none"> X </span>
        </Button>
    </div>
</template>

<style lang="sass" scoped>
button.x-button,
button.resize-button
    height: 30px
    width: 30px
</style>
