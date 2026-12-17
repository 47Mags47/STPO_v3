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
        header="Федеральная социальная доплата (Категории АСП)"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasDeleteButton="true"
        :data="categories.data"
        :meta="categories.meta"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'name',
                width: '400px'
            },
            {
                title: 'Категория СФР',
                dataIndex: 'sfr_category.name',
            },
            {
                title: 'Признак СФР',
                dataIndex: 'sfr_category.pay_number',
                width: '150px',
                position: 'center-right'
            },
        ]"
    />
</template>
