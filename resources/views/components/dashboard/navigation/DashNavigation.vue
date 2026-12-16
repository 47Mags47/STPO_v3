<script>
import { router, usePage } from "@inertiajs/vue3";
import Ico from '../../other/Ico.vue';
import BaseDashNavigation from './components/BaseDashNavigation.vue';
import { route } from "ziggy-js";

export default {
    components: {
        Ico,
        BaseDashNavigation
    },

    data() {
        return {
            chosenNavItem: null
        }
    },

    computed: {
        current_user: () => usePage().props.current_user.data,
        navItems() {
            return [
                {
                    url: route('dashboard'),
                    name: 'Данные',
                    isHover: false,
                },
                {
                    url: route('base.users.edit', { user: this.current_user.id }),
                    name: 'Настройки',
                    isHover: false,
                },
                this.current_user.divisions.length > 1 ? {
                    url: route('select-division.index'),
                    name: 'Сменить организацию',
                    isHover: false,
                } : null,
            ].filter(Boolean)
        },
    },

    methods: {
        routeTo(routeName) {
            router.get(routeName);
        },
        navItemClickHandler(item) {
            this.chosenNavItem = item
            this.routeTo(item.url)
        },
        logout() {
            router.post(route('auth.logout'))
        }
    },

    created() {
        // по умолчанию выбранный элемент это объект, у которого свойство url = текущему url
        this.chosenNavItem = this.navItems.find(navItem => navItem.url === location.href)
    },
}
</script>

<template>
    <div class="h-fit w-full">
        <BaseDashNavigation>
            <template #content>

                <span v-for="(item, i) in navItems"
                :key="i"
                @click="navItemClickHandler(item)"
                class="rounded px-2! text-lg! hover:text-gray-400! active:text-black! cursor-pointer select-none whitespace-nowrap"
                :class="chosenNavItem?.url === item.url ? 'text-gray-400!' : null">
                    {{ item.name }}
                </span>

                <div class="h-full w-full flex justify-end items-center select-none">
                    <button class="flex group cursor-pointer h-full p-1.5! items-center" @click="logout">
                        <Ico type="logout" class="text-red-400!" />
                        <span class="text-red-400! text-lg! rounded px-2! group-hover:text-red-300! group-active:text-red-600!"> выход </span>
                    </button>
                </div>

            </template>
        </BaseDashNavigation>
    </div>
</template>
