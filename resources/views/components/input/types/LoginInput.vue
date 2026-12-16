<script>
import StringInput from './StringInput.vue';
import Ico from '../../other/Ico.vue';

export default {
    components: {
        StringInput,
        Ico
    }
}
</script>

<template>
    <div class="login-input">
        <Ico type="user" />
        <StringInput v-bind="$attrs" />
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
