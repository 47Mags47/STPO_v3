<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        equivalents: () => usePage().props.equivalents,
    },
};
</script>

<template>
    <Table
        type="main"
        header="Федеральная социальная доплата (Эквиваленты по проезду)"
        :hasCreateButton="true"
        :data="equivalents.data"
        :meta="equivalents.meta"
        :columns="[
            {
                title: 'Категория',
                dataIndex: 'category.name',
            },
            {
                title: 'Сумма',
                dataIndex: 'equivalent',
            },
            {
                title: 'Начало',
                type: 'date',
                dataIndex: 'date_start',
            },
            {
                title: 'Конец',
                type: 'date',
                dataIndex: 'date_end',
            },
        ]"
    />
</template>
