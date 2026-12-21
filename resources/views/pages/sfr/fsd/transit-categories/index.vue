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
        header="Федеральная социальная доплата (Категории проезда)"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasDeleteButton="true"
        :data="categories.data"
        :meta="categories.meta"
        :columns="[
            {
                title: 'wp ID',
                dataIndex: 'wp_category_id',
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
        ]"
    />
</template>
