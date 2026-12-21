<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        categories: () => usePage().props.categories,
    },
};
</script>

<template>
    <Table
        type="main"
        header="Федеральная социальная доплата (Категории СФР)"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasDeleteButton="true"
        :data="categories.data"
        :meta="categories.meta"
        :columns="[
            {
                title: 'Признак',
                dataIndex: 'pay_number',
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
        ]"
    />
</template>
