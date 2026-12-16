<script>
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
        goToFileClickHandler() {
            window.location.href = route('files.download', { 'file': this.context.file_id})
            this.closeFunction()
        }
    }
};
</script>

<template>
    <BaseNotification>
        <template #content>
            <p class="message-text">
                Файл "{{ context.file_name }}" готов к загрузке
            </p>
        </template>
        <template #action>
            <Button type="main" v-if="context.file_id" class="go-to-file" @click="goToFileClickHandler">
                Загрузить файл
                <Ico type="download" />
            </Button>
        </template>
    </BaseNotification>
</template>

<style lang="sass" scoped>
.notification-container
    .message-text
        overflow-wrap: break-word

    .go-to-file
        .ico-container
            width: 20px
            height: 20px
</style>
