<script>
import { FileResourceTable } from "@components";
import { router, usePage } from "@inertiajs/vue3";
import { DateTime } from "luxon";

export default {
    components: {
        FileResourceTable,
    },
    computed: {
        current_user: () => usePage().props.current_user.data,
        event: () => usePage().props.event.data,
    },
    methods: {
        goToRecipientsButtonClickHandler(file){
            router.visit(route('payment.recipients.index', {
                'paymentFile': file.id
            }))
        },
        getpaymentColumnValue(row){
            let payment_name = row.event.payment.name
            let payment_date = DateTime.fromISO(row.event.in_date).toFormat('dd.MM.yyyy')

            return payment_name + '<br>На: ' + payment_date
        },
        hasPermission
    },
}
</script>

<template>
    <FileResourceTable
        caption="Выплаты (Файлы на выплату)"
        fileChannel="payment.payment-files"
        :hasCreateButton="hasPermission('payment_worker')"
        :hasDeleteButton="true"
        :rowLinks="[
            {
                'ico': 'user',
                'onClick': (file) => goToRecipientsButtonClickHandler(file)
            }
        ]"
        :columns="[
            {
                title: 'Выплата',
                dataIndex: 'event.payment.name',
                width: '350px',
                value: (row) => getpaymentColumnValue(row),
            },
            {
                title: 'Файл',
                dataIndex: 'file.name',
            },
            {
                title: 'Банк',
                dataIndex: 'bank.name',
                width: '300px',
            },
            {
                title: 'Записей',
                dataIndex: 'recipients_count',
                width: '100px',
            },
            {
                title: 'Сумма',
                dataIndex: 'amount',
                width: '100px',
            },
            {
                title: 'Организация',
                dataIndex: 'division.name',
                isVisible: hasPermission('veteran_admin')
            },
        ]"
    />
</template>
