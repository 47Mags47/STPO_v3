<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        modulGroups: () => usePage().props.modulGroups,
    },
};
</script>

<template>
    <Table
        type="main"
        header="Группы модулей"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="modulGroups.data"
        :meta="divisions.meta"
        :columns="[
            {
                title: 'Код',
                dataIndex: 'code',
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
        ]"
    />
</template>
