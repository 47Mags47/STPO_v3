<script>
import { usePage }      from '@inertiajs/vue3';
import { Ico, Button }  from '@components';
import Notification     from '../components/notifications/Notification.vue';

export default {
    inject: ['isChristmas'],

    components: {
        Ico,
        Button,
        Notification
    },

    data() {
        return {
            isOpen: false,
            isLoaded: false,
            notifications: [],
            channel: null
        }
    },
    computed: {
        currentUser: () => usePage().props.current_user?.data,

        numberNots() {
            return this.notifications.filter(notification => !notification.is_readed).length
        },
    },
    methods: {
        togleOpen() {
            this.isOpen = !this.isOpen
        },

        closePopup() {
            this.isOpen = false
        },

        outsideClickHandler() {
            this.isOpen = false
        },

        deleteNotificationsClickHandler(e) {
            http.post(route('notifications.destroy'))
            this.notifications = []
        }
    },

    watch: {
        isOpen(newVal){
            //Прокрутка
            if (newVal && this.$refs.notificationList) {
                this.$refs.notificationList.scrollTop = this.$refs.notificationList.scrollHeight
            }

            // Помечаем оповещения прочитанными
            if(newVal && this.numberNots > 0)
                http.post(route('notifications-readAll'))

            // Обновляем список непрочитаных
            if(!newVal && this.numberNots > 0)
                this.notifications = this.notifications.map((notification) => ({...notification, is_readed: true}))
        }
    },

    mounted(){
        this.channel = `user.${this.currentUser.id}.notifications`
        this.notifications = this.currentUser.notifications

        Echo.private(this.channel)
            .listen('.new-notification', (data) => {
                this.notifications.push(data)
                if (
                    route().current('appeal.messages.index') &&
                    data.notification.type.code === 'new_message' &&
                    Number(route().params.appeal) === data.notification.context.appeal_id
                ) {
                    http.post(route('notification-read'), { id: data.notification.id })
                    data.notification.is_readed = true
                }
            });
    },

    unmounted(){
        Echo.leave(this.channel)
    }
}
</script>

<template>
    <div class="notifications-container" v-outsideClick="outsideClickHandler">
        <Button type="main" class="bell-container size-[40px]!" @click="togleOpen">
            <Ico type="bell" />
            <span v-if="isChristmas?.()" class="absolute top-[6px] left-[7px] text-[20px]">🎀</span>
            <div v-show="numberNots > 0" class="couner-container">
                <span class="text-white!"> {{ numberNots <= 99 ? numberNots : '99+' }} </span>
            </div>
        </Button>

        <div class="notification-list-container" :class="{ 'open': isOpen }">
            <div v-if="notifications.length > 0" class="notification-list" ref="notificationList">
                <template v-for="notification in notifications">
                    <Notification v-bind="notification" :closeFunction="closePopup" />
                </template>
            </div>

            <div v-else class="empty-notifications-container">
                <Ico type="circle-check"/>
                <span> уведомлений нет :) </span>
            </div>

            <div class="notification-footer">
                <Button v-if="notifications.length > 0" type="red" text="очистить" @click="deleteNotificationsClickHandler"/>
            </div>
        </div>
    </div>
</template>

<style lang="sass" scoped>
.notifications-container
    :deep(.bell-container)
        position: relative
        .couner-container
            position: absolute

            top: -5%
            right: 0%

            width: 19px
            height: 19px

            padding: 5px

            border-radius: 50%

            display: flex
            justify-content: center
            align-items: center

            font-size: .8rem
            font-weight: boldy
            line-height: .4rem

            background: red

            user-select: none

    .notification-list-container
        position: absolute
        top: 100%
        right: 6px

        display: flex
        flex-direction: column

        width: 350px
        height: 0

        overflow: hidden

        transition: .5s

        border-radius: 0 0 0 16px

        &.open
            height: 400px
            width: 350px
        .notification-list
            width: 100%
            flex: 1
            min-height: 0

            display: flex
            flex-direction: column

            overflow-y: auto
            overflow-x: hidden

            transition: .5s
            @include hidden-scroll()

        .empty-notifications-container
            width: 100%
            flex: 1
            min-height: 0

            display: flex
            flex-direction: column
            gap: 10px
            justify-content: center
            align-items: center

            background: var(--menu-background-color)
            .ico-container
                width: 125px
                height: 125px
                color: var(--color-green-400)
            span
                font-size: 2rem
                font-weight: bold
                color: white

        .notification-footer
            flex-shrink: 0
            height: 40px
            display: flex
            align-items: center
            justify-content: center
            background: var(--menu-background-color)
            border-top: var(--table-border)
            padding: 0.6rem

            :deep(button)
                height: 100%
                width: 100%
</style>
