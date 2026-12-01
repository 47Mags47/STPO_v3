<script>
import Baseinput from '../Baseinput.vue';
import Ico from '../../../Ico.vue';

export default {
    components: {
        Baseinput,
        Ico
    }
}
</script>

<template>
    <div class="login-input">
        <Ico type="user" />
        <Baseinput
            v-bind="$attrs"
            type="text"
        />
    </div>
</template>

<style lang="sass" scoped>
.login-input
    @include input()

    display: flex
    gap: 5px
    align-items: center
    justify-content: space-between

    .ico-container
        flex-shrink: 0
        width: 18px
    input
        padding: 0
        border: 0
</style>
