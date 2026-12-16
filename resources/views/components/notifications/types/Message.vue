<script>
import { router } from "@inertiajs/vue3";

import Ico from "../../other/Ico.vue";
import Button from "../../button/Button.vue"
import BaseNotification from "./../BaseNotification.vue"

export default {
    components: {
        BaseNotification,
        Ico,
        Button
    },
    props: {
        message: {
            type: String,
            default: null
        },
        context: {
            type: Object,
            default: () => ({})
        },
        closeFunction: {
            type: Function,
            default: () => ({})
        }
    },

    methods: {
        goToMessageClickHandler() {
            router.get(this.context.target_url)
            this.closeFunction()
        }
    }
};
</script>

<template>
    <BaseNotification type="message" ico="message">
        <template #content>
            <p class="message-text">{{ message }}</p>
        </template>
        <template #action>
            <Button
                v-if="context.target_url"
                type="main" class="go-to-message"
                @click="goToMessageClickHandler"
            >
                Перейти в чат
                <Ico type="arrow-right" />
            </Button>
        </template>
    </BaseNotification>
</template>

<style lang="sass" scoped>
.notification-container
    .message-text
        overflow-wrap: break-word

    .go-to-message
        .ico-container
            width: 20px
            height: 20px
</style>
