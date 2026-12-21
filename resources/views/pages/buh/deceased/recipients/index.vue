<script>
import { Table } from '@components';
import { router, usePage } from '@inertiajs/vue3';

export default {
    components: {
        Table
    },
    computed: {
        report: () => usePage().props.report.data,
        recipients: () => usePage().props.recipients
    },
    methods: {
        goToEditButtonClickHandler(recipient) {
            router.get(route('buh.deceased.recipients.edit', {
                report: this.report.id,
                recipient: recipient.id
            }))
        }
    }
}
</script>

<template>
    <Table
        type="main"
        header="Получатели"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :onEditButtonClick="goToEditButtonClickHandler"
        :data="recipients.data"
        :meta="recipients.meta"
        :columns="[
            {
                title: 'ФИО умершего',
                value: (row) => `${row.deceased_last_name}<br>${row.deceased_first_name}<br>${row.deceased_middle_name}`
            },
            {
                title: 'ФИО члена семьи',
                value: (row) => `${row.famaly_member_last_name}<br>${row.famaly_member_first_name}<br>${row.famaly_member_middle_name}`
            },
            {
                title: 'ФИО получателя',
                value: (row) => `${row.recipient_last_name}<br>${row.recipient_first_name}<br>${row.recipient_middle_name}`
            },
            {
                title: 'Детские',
                type: 'bool',
                dataIndex: 'is_recipient'
            },
            {
                title: 'Счет',
                dataIndex: 'account'
            },
            {
                title: 'Сумма',
                dataIndex: 'summ'
            },
        ]"
    />
</template>
