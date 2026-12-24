<script>
import { Link } from "@inertiajs/vue3";
import { Form } from '@components';

export default {
    components: {
        Form,
        Link,
    },
};
</script>

<template>
    <Form
        type="resource"
        header="Вход"
        sbm="Войти"
        :action="route('auth.users.login')"
        :inputs="[
            {
                type: 'login',
                name: 'login',
                label: 'Логин',
                autocomplete: true,
            },
            {
                type: 'password',
                name: 'password',
                label: 'Пароль',
                autocomplete: true,
            },
            {
                type: 'checkbox',
                name: 'remember',
                label: 'Запомнить меня',
            },
        ]"
    >
        <template #footer>
            <Link :href="route('auth.users.create')"> Зарегистрироваться </Link>
        </template>
    </Form>
</template>
