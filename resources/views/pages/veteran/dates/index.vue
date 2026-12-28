<script>
import { router, usePage }  from '@inertiajs/vue3';
import { Table }            from '@components'

export default {
    components: {
        Table
    },

    data(){
        return {
            router
        }
    },

    computed: {
        dates: () => usePage().props.dates,
    }
}
</script>

<template>
    <Table
        type="main"
        header="Даты отчета"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasShowButton="true"
        :data="dates.data"
        :meta="dates.meta"
        :row-classes="(row) => {
            if (row.is_active)
                return 'row-active'
            return ''
        }"
        :columns="[
            {
                type: 'date',
                title: 'Дата',
                dataIndex: 'in_date',
                hasSort: true
            },
            {
                type: 'bool',
                title: 'Активно',
                dataIndex: 'is_active',
                hasSort: true
            }
        ]"
        :filters="[
            {
                type: 'dateFilter',
                isRange: true,
                name: 'in_date',
            },
            {
                type: 'checkboxFilter',
                name: 'is_active',
                label: 'Активно'
            },
        ]"
        :rowLinks="[
            {
                ico: 'pen',
                onClick: (date) => router.put(route('veteran.dates.update', { date:date.id }), { is_active: !date.is_active })
            }
        ]"
    />
</template>
