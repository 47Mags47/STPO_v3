<script>
import { usePage }  from '@inertiajs/vue3';
import { Table }    from '@components'

export default {
    components: {
        Table
    },
    computed: {
        payments: () => usePage().props.payments
    }
}
</script>

<template>
    <Table
        type='main'
        header="Выплаты (реестры выплат)"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="payments.data"
        :meta="payments.meta"
        :columns="[
            {
                title: 'Код',
                dataIndex: 'code',
                hasSort: true,
                width: '100px',
            },
            {
                title: 'КБК',
                dataIndex: 'kbk',
                hasSort: true,
                width: '200px',
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort: true,
            },
        ]"
    />
</template>
