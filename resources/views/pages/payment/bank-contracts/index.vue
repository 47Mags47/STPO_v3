<script>
import { ResourceTable } from "@components";
import { router, usePage } from "@inertiajs/vue3";

export default {
    components: {
        ResourceTable,
    },

    computed: {
        bank_contracts: () => usePage().props.bank_contracts,
    },
}
</script>
<template>
    <ResourceTable
        caption="Выплаты (Договора с банками)"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="bank_contracts.data"
        :meta="bank_contracts.meta"
        :columns="[
            {
                title: 'Номер',
                dataIndex: 'number',
                width: '200px',
            },
            {
                type: 'date',
                title: 'Заключен',
                dataIndex: 'signed_at',
                width: '125px',
            },
            {
                title: 'Наименование банка',
                dataIndex: 'bank.name',
                width: '400px',
            },
            {
                title: 'Шаблон',
                dataIndex: 'template.description',
            }
        ]"
    />
</template>
