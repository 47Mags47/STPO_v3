<script>
import Header from "../includes/Header.vue";
import BaseLayout from "./BaseLayout.vue";
import SubHeader from '../includes/SubHeader.vue';
import Pashalka from '../components/pashalki/Pashalka.vue'
import ChristmasLayout from "./ChristmasLayout.vue";

export default {
    components: {
        BaseLayout,
        Header,
        SubHeader,
        Pashalka,
        ChristmasLayout
    },
};
</script>

<template>
    <BaseLayout name="auth-layout">
            <Pashalka type="hook" :on-finish="() => {}" />
            <ChristmasLayout>
                <Header />
                <SubHeader />
                <div class="content">
                    <slot />
                </div>
            </ChristmasLayout>
    </BaseLayout>
</template>

<style lang="sass">
.auth-layout
    display: flex
    flex-direction: column
    height: 100vh

    .content
        flex: 1
        overflow-x: hidden
        @include scroll()
</style>
