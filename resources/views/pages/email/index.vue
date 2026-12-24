<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components'

export default {
    components: {
        Form
    },
    computed: {
        current_user() {
            return usePage().props.current_user.data
        }
    }
}
</script>

<template>
    <Form
        sbm="Отправить"
        :action="route('verification.send')"
        :inputs="[
            {
                type: 'email',
                name: 'email',
                label: 'E-mail',
                class: 'text-gray-500! border-gray-400! cursor-not-allowed',
                value: current_user.email,
                readonly: true,
            }
        ]"
    >
            <template #header>
                <div>
                    <span class="text-[16px]">
                        Адрес электронной почты (email)
                    </span>
                </div>
            </template>
    </Form>
</template>
