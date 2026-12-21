<script>
import { usePage } from "@inertiajs/vue3";
import { Table }   from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        moduls: () => usePage().props.moduls,
    },
};
</script>

<template>
    <Table
        type="main"
        header="Модули"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="moduls.data"
        :meta="divisions.meta"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
            {
                title: 'Наименование роута',
                dataIndex: 'route_name',
            },
            {
                title: 'Группа',
                dataIndex: 'group.name',
            },
        ]"
    />
</template>
