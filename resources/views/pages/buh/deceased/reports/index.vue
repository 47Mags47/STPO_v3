<script>
import { Table } from '@components';
import { router, usePage } from '@inertiajs/vue3';

export default {
    components: {
        Table
    },
    computed: {
        reports: () => usePage().props.reports
    },
    methods: {
        goToRecipients(report) {
            router.get(route('buh.deceased.recipients.index', { report: report.id }))
        },

        startFileGenerate(report) {
            router.get(route('buh.deceased.reports.show', { report: report.id }))
        }
    }
}
</script>

<template>
    <Table
        type="main"
        header="Распоряжения"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :data="reports.data"
        :meta="reports.meta"
        :columns="[
            {
                title: 'Номер',
                dataIndex: 'number',
            },
            {
                type: 'date',
                title: 'От',
                dataIndex: 'in_date',
                width: '150px'
            },
        ]"
        :rowLinks="[
            {
                ico: 'user',
                onClick: goToRecipients
            },
            {
                ico: 'file-zipper',
                onClick: startFileGenerate
            }
        ]"
    />
</template>
