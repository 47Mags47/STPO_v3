<script>
import { usePage, router }  from "@inertiajs/vue3";
import { DashboardLayout }  from "@layouts";
import { Form, Button }     from '@components';
import { toggleTheme }      from '@/other/theme';

export default {
    components: {
        DashboardLayout,
        Form,
        Button
    },

    computed: {
        current_user: () => usePage().props.current_user.data,
    },

    methods: {
        toggleTheme,

        routeTo(routeName) {
            router.get(route(routeName))
        }
    },
}
</script>

<template>
    <DashboardLayout>
        <Form>
            <template #header>
                <div>
                    <span class="text-2xl"> Настройки </span>
                </div>
            </template>

            <template #content>
                <Button type="main" class="user-edit-button" :on-click="() => routeTo('email.edit')">
                    Сменить почту
                </Button>
                <Button type="main" class="user-edit-button" :on-click="() => routeTo('password.edit')">
                    Сменить пароль
                </Button>
                <Button
                    v-if="this.current_user.divisions.length > 1"
                    type="main"
                    class="user-edit-button"
                    :on-click="() => routeTo('select-division.index')"
                >
                    Сменить организацию
                </Button>
                <Button type="main" class="user-edit-button" :on-click="toggleTheme">
                    Сменить тему
                </Button>
            </template>
        </Form>
    </DashboardLayout>
</template>

<style lang="sass" scoped>
:deep(.user-edit-button.button)
    width: 100%
</style>
