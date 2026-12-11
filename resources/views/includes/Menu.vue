<script>
import { router, usePage } from "@inertiajs/vue3";
import Ico from "../components/Ico.vue";
import BlueButton from "../components/buttons/BlueButton.vue";
import { List } from "./../components/List";

export default {
    components: {
        Ico,
        List,
        BlueButton
    },

    data() {
        return {
            menu: usePage().props.menu ?? [],
            isOpen: false,
        };
    },

    computed: {
        menuList() {
            const modules = this.menu.modules ?? [];
            const groups = this.menu.module_groups ?? [];

            const menu = groups.map(group => ({
                label: group.name,
                childs: modules
                    .filter(module => module.group_id === group.id)
                    .map(module => ({
                        label: module.name,
                        route: module.route_name
                    }))
            }));

            // Добавляем модули без группы
            const standaloneModules = modules
                .filter(module => module.group_id === null)
                .map(module => ({
                    label: module.name,
                    route: module.route_name
                }));

            return [
                ...standaloneModules,
                ...menu.filter(group => group.childs.length > 0)
            ];
        }
    },

    methods: {
        menuItemClickHandler(item) {
            router.visit(route(item.route))
            this.isOpen = false
        },
        togleOpen() {
            this.isOpen = !this.isOpen
        },
        outsideClickHandler(){
            this.isOpen = false
        }
    }
};
</script>

<template>
    <div class="menu-container" v-if="menuList.length > 0" v-outsideClick="outsideClickHandler">
        <BlueButton class="button-container size-[40px]!" @click="togleOpen">
            <Ico type="bars" />
        </BlueButton>
        <div :class="{ 'menu-list-container': true, open: isOpen }">
            <List :items="menuList" :onItemClick="(item) => menuItemClickHandler(item)" />
        </div>
    </div>
</template>

<style lang="sass" scoped>
.menu-container
    :deep()
        .button-container
            width: 25px
            height: 25px
            cursor: pointer
        .menu-list-container
            position: absolute
            top: 100%
            right: 0

            width: 0
            height: calc(100vh - 60px)

            background: var(--menu-background-color)

            overflow: hidden
            z-index: 1000
            transition: .5s
            &.open
                width: 350px

    .list-container
        :deep()
            .list-item-container
                font-size: 1.2rem
                white-space: nowrap
                &:hover
                    background: var(--menu-background-color-hover)
            .list-group-container .list-group-label
                font-size: 1.2rem
                white-space: nowrap
                &:hover
                    background: var(--menu-background-color-hover)
</style>
