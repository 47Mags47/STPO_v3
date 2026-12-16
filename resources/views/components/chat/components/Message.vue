<script>
import { defineAsyncComponent } from 'vue';
import { usePage, router }      from '@inertiajs/vue3';
import { DateTime }             from 'luxon';
import Button                   from '../../button/Button.vue';
import Ico                      from '../../other/Ico.vue';
import PreviewImage             from './PreviewImage.vue';

export default {
    components: {
        Ico,
        FileTypeIco: defineAsyncComponent(() => import('../../other/FileTypeIco.vue')),
        Button,
        PreviewImage
    },

    props: {
        message: {
            type: Object
        },
    },

    data() {
        return {
            DateTime,
            previewImage: null,
        }
    },

    computed: {
        current_user: () => usePage().props.current_user?.data,
        isMine() {
            return this.current_user.id === this.message?.sender?.id
        },

        fileAttachments() {
            return this.message.attachments.filter((attachment) => attachment.mime !== false ? !attachment.mime.startsWith('image/') : true)
        },

        imageAttachments() {
            return this.message.attachments.filter((attachment) => attachment.mime !== false ? attachment.mime.startsWith('image/') : false)
        },
    },

    methods: {
        onSelectImage(image) {
            this.previewImage = image
        },
        onCloseImage() {
            this.previewImage = null
        },
        fileShowClickHandler(file) {
            window.open(route('files.download', { file: file.id }), '_blank')
        },
        routeTo() {
            router.get(route('base.users.show', { user: this.message.sender.id }))
        }
    }
}
</script>

<template>
    <div class="message-container" :class="{ 'mine': isMine, 'is-system': message.is_system }">
        <template v-if="message.is_system">
            <div class="relative w-full rounded-lg text-white text-2xl py-3! flex items-center justify-center bg-(--menu-background-color)">
                {{ message.message }}
                <span class="absolute right-2.5 bottom-1.5 text-[1rem]">
                    {{ DateTime.fromISO(message.created_at).toFormat('HH:mm') }}
                </span>
            </div>
        </template>

        <template v-else>
            <div class="message-wrapper">
                <div class="message-sender" v-if="message.sender !== null">
                    <button class="flex items-center cursor-pointer gap-3 pr-10!" @click="routeTo">
                        <img
                            v-if="![null, undefined].includes(message.sender.avatar)"
                            :src="message.sender.avatar"
                        />
                        <Ico
                            v-else
                            class="avatar-mock-ico"
                            type="circle-user"
                        />
                        <span>{{ message.sender.name }}</span>
                    </button>
                </div>

                <div v-if="imageAttachments.length > 0" class="message-attachment-images-wrapper" :class="['grid-type-' + ((imageAttachments.length + 3) % 3)]">
                    <div v-for="image in imageAttachments" class="image-wrapper" @click="onSelectImage(image)">
                        <img :src="route('files.show', {file: image.id})" :alt="image.name">
                        <div class="view-backdrop-wrap"><Ico type="eye" /></div>
                    </div>
                </div>

                <div class="message-content" v-if="message.message !== null">
                    {{ message.message }}
                </div>

                <div v-if="fileAttachments.length > 0" class="message-attachment-files-wrapper">
                    <div v-for="file in fileAttachments" class="file-wrapper" @click="fileShowClickHandler(file)">
                        <FileTypeIco :file />
                        <div class="file-name">{{ file.name }}</div>
                    </div>
                </div>

                <div class="message-footer">
                    <Ico v-if="current_user.id === message.sender?.id && message.is_readed" type="check-double"
                        class="readed" />
                    <Ico v-else-if="current_user.id === message.sender?.id && !message.is_readed" type="check"
                        class="not-readed" />
                    <span class="date">
                        {{ DateTime.fromISO(message.created_at).toFormat('HH:mm') }}
                    </span>
                </div>
            </div>

            <PreviewImage
                v-if="previewImage"
                :preview-image
                :on-select="onSelectImage"
                :on-close="onCloseImage"
                :image-attachments
            />
        </template>
    </div>
</template>

<style lang="sass" scoped>

.message-container
    position: relative
    width: 100%

    display: flex
    flex-direction: column
    align-items: flex-start

    margin-top: 10px

    .message-wrapper
        width: fit-content
        max-width: 40%

        padding: 10px 10px

        border-radius: 0.75rem
        background: var(--chat-other-message-background-color)

        display: flex
        flex-direction: column
        gap: 7px
        .message-sender
            display: flex
            align-items: center
            gap: 8px
            img
                border: var(--border)
            img, .avatar-mock-ico
                width: 40px
                border-radius: 100%
            button
                &:hover
                    span
                        color: var(--text-hover-color)

                span
                    color: var(--text-color)

                    font-weight: bold

        .message-attachment-images-wrapper
            width: fit-content

            display: grid
            grid-template-columns: repeat(6, 1fr)
            grid-gap: 5px
            &.grid-type-1
                .image-wrapper:nth-child(1)
                    grid-column: span 6

            &.grid-type-2
                .image-wrapper:nth-child(1)
                    grid-column: span 3
                .image-wrapper:nth-child(2)
                    grid-column: span 3

            &.grid-type-0
                .image-wrapper:nth-child(1)
                    grid-column: span 2
                .image-wrapper:nth-child(2)
                    grid-column: span 2
                .image-wrapper:nth-child(3)
                    grid-column: span 2

            .image-wrapper
                position: relative

                grid-column: span 2
                height: 250px

                border-radius: 5px
                overflow: hidden

                display: flex
                justify-content: center
                align-items: center

                cursor: pointer
                .view-backdrop-wrap
                    position: absolute

                    top: 0
                    left: 0

                    width: 100%
                    height: 100%

                    background: #00000000
                    backdrop-filter: none

                    display: flex
                    justify-content: center
                    align-items: center

                    transition: .5s
                    .ico-container
                        width: 45px
                        height: 45px

                        transition: .5s

                        opacity: 0
                &:hover .view-backdrop-wrap
                    background: #00000010
                    backdrop-filter: blur(2px)
                    .ico-container
                        opacity: 100
                img
                    object-fit: cover

        .message-attachment-files-wrapper
            display: flex
            flex-direction: column
            gap: 5px
            .file-wrapper
                width: 100%
                height: 50px

                padding: 0 5px

                border-radius: 5px

                display: grid
                grid-auto-flow: column
                grid-template-columns: 45px auto
                grid-gap: 1rem
                align-items: center

                cursor: pointer

                transition: .5s
                &:hover
                    background: #00000020
                .file-name
                    white-space: nowrap
                    overflow: hidden
                    text-overflow: ellipsis

        .message-footer
            display: flex
            align-items: center
            justify-content: flex-end
            gap: 5px
            .date
                font-size: .8rem
                font-weight: bold
                color: var(--chat-message-time-send-color)
    &.mine
        align-items: flex-end
        .message-wrapper
            background: var(--chat-my-message-background-color)
        .message-footer
            justify-content: flex-start
            .ico-container
                width: 14px
                height: 1lh
                &.readed
                    color: var(--chat-message-readed-color)
                &:not(.readed)
                    color: var(--chat-message-not-readed-color)
</style>
