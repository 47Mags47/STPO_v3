<script>
import { usePage, router } from "@inertiajs/vue3";
import { DashboardLayout } from "@layouts";
import { VerticalForm, BlueButton } from '@components';
import { toggleTheme } from '@/other/theme';
import { route } from "ziggy-js";

export default {
    components: {
        DashboardLayout,
        VerticalForm,
        BlueButton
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
        <VerticalForm>
            <template #header>
                <div>
                    <span class="text-2xl"> Настройки </span>
                </div>
            </template>

            <template #content>
                <BlueButton :on-click="() => routeTo('email.edit')">
                    Сменить почту
                </BlueButton>
                <BlueButton :on-click="() => routeTo('password.edit')">
                    Сменить пароль
                </BlueButton>
                <BlueButton
                    v-if="this.current_user.divisions.length > 1"
                    :on-click="() => routeTo('select-division.index')"
                >
                    Сменить организацию
                </BlueButton>
                <BlueButton :on-click="toggleTheme">
                    Сменить тему
                </BlueButton>
            </template>
        </VerticalForm>
    </DashboardLayout>
</template>
