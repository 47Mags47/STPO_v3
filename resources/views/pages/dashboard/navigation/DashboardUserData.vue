<script>
import { usePage, router }          from "@inertiajs/vue3";
import { DashboardLayout }          from "@layouts";
import { Form, Ico, Input, Button } from '@components';

export default {
    components: {
        DashboardLayout,
        Form,
        Input,
        Ico,
        Button
    },
    data() {
        return {
            formDisabled: true,
            first_name: '',
            last_name: '',
            middle_name: '',
            avatarPreview: null
        }
    },
    methods: {
        editClickHandler(event, value) {
            this.formDisabled = !value
        },
        submitHandler(){
            this.formDisabled = true
        },

        openAvatarInput() {
            if (this.formDisabled)
                return
            this.$refs.avatarInput.click();
        },

        onAvatarChange(event) {
            if (this.formDisabled)
                return

            const file = event.target.files[0];

            if (!file) return;

            this.avatarPreview = URL.createObjectURL(file);
        },

        emailClickHandler(e) {
            router.post(route('verification.send'))
        }
    },
    computed: {
        current_user: () => usePage().props.current_user.data,
        isEmailVerified() {
            return this.current_user.is_email_verified
        },
        warnings() {
            const warnings = []

            if (!this.isEmailVerified)
                warnings.push({ type: 'email', text: 'Почта не подтверждена!' })

            return warnings
        },
        full_name() {
            let full_name = ''

            if (this.last_name)
                full_name += this.last_name + ' '
            if (this.first_name)
                full_name += this.first_name.charAt(0).toUpperCase() + '.'
            if (this.middle_name)
                full_name += this.middle_name.charAt(0).toUpperCase() + '.'

            return full_name
        },

        inputsForm() {
            return [
                {
                    type: 'string',
                    name: 'first_name',
                    label: '* Имя',
                    value: this.first_name,
                    readonly: this.formDisabled,
                    onInput: (val) => {
                        this.first_name = val.target.value
                    }
                },
                {
                    type: 'string',
                    name: 'last_name',
                    label: 'Фамилия',
                    value: this.last_name,
                    readonly: this.formDisabled,
                    onInput: (val) => {
                        this.last_name = val.target.value
                    }
                },
                {
                    type: 'string',
                    name: 'middle_name',
                    label: 'Отчество',
                    value: this.middle_name,
                    readonly: this.formDisabled,
                    onInput: (val) => {
                        this.middle_name = val.target.value
                    }
                },
                {
                    type: 'string',
                    name: 'full_name',
                    label: '* Отображаемое имя',
                    value: this.full_name,
                    readonly: true
                },
                {
                    type: 'string',
                    name: 'login',
                    label: '* Логин',
                    value: this.current_user.login,
                    readonly: this.formDisabled
                },
                {
                    type: 'string',
                    name: 'email',
                    label: 'почта',
                    value: this.current_user.email,
                    readonly: true
                },
                {
                    type: 'string',
                    name: 'division',
                    label: 'организация',
                    value: this.current_user.current_division?.name,
                    readonly: true
                },
                {
                    type: 'phone',
                    name: 'phone',
                    label: 'Телефон',
                    hasDob: true,
                    value: this.current_user.phone,
                    dobValue: this.current_user.phone_dob,
                    readonly: this.formDisabled
                },
            ]
        }
    },

    created() {
        this.first_name = this.current_user.first_name ?? ''
        this.last_name = this.current_user.last_name ?? ''
        this.middle_name = this.current_user.middle_name ?? ''
    },
}
</script>

<template>
    <DashboardLayout>
        <Form
            :inputs="inputsForm"
            :sbm-disabled="formDisabled"
            :action="route('base.users.update', { user: current_user.id })"
            @success="submitHandler"
            method="put"
        >
            <template #header>
                <div class="grid grid-cols-3 items-center">
                    <div
                        class="avatar-wrapper flex items-center justify-center"
                        :class="formDisabled ? 'cursor-not-allowed' : 'cursor-pointer'"
                        @click="openAvatarInput"
                    >
                        <Ico
                            v-if="!formDisabled"
                            class="avatar-upload-ico"
                            type="cloud-upload"
                        />
                        <img :src="avatarPreview ?? current_user.avatar"/>
                        <input
                            ref="avatarInput"
                            type="file"
                            name="avatar"
                            accept="image/*"
                            hidden
                            @change="onAvatarChange"
                        />
                    </div>

                    <span class="text-2xl!"> Данные </span>
                    <Input type="switcher"
                        class="justify-self-end"
                        :on-change="editClickHandler"
                        :value="!formDisabled"
                        label="редактировать"
                    />
                </div>

                <ul
                    v-if="warnings.length"
                    class="warnings-form"
                >
                    <template
                        v-for="(warning, index) in warnings"
                        :key="index"
                    >
                        <li v-if="warning.type === 'email'">
                            <span class="warning-text-wrapper"> {{ warning.text }} </span>
                            <Button @click="emailClickHandler" v-tooltip="'Отправить запрос повторно'">
                                <Ico type="arrow-rotate-left" />
                            </Button>
                        </li>
                        <li v-else>
                            <span class="warning-text-wrapper"> {{ warning.text }} </span>
                        </li>
                    </template>
                </ul>

            </template>
        </Form>
    </DashboardLayout>
</template>

<style lang="sass" scoped>
.warnings-form
    background: var(--warning-background-color)
    border-radius: $input-border-radius
    display: flex
    justify-content: start
    padding: 7px
    border-left: 6px solid var(--warning-border-color)
    margin-top: 14px
    font-size: 14px

    > li
        position: relative
        width: 100%
        font-size: 1rem
        display: flex
        align-items: center
        justify-content: space-between

        .warning-text-wrapper
            display: flex
            align-items: center
            gap: .6rem
            color: var(--warning-text-color)

            &::before
                content: ''
                flex: 0 0 5px
                width: 5px
                height: 5px
                border-radius: 50%
                background: currentColor

        :deep(button)
            height: 30px
            width: fit-content

.avatar-wrapper
    position: relative
    overflow: hidden
    width: 148px
    height: 148px

    border: var(--border)
    border-radius: 100%

    .avatar-upload-ico
        display: none

    &:hover
        &::after
            content: ''
            position: absolute
            inset: 0
            background: black
            opacity: 0.2
            transition: opacity 0.5s ease
            pointer-events: none

        .avatar-upload-ico
            display: block
            position: absolute
            width: 80px
            height: 80px
            color: white
            z-index: 1
</style>
