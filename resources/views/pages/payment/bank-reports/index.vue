<script>
import { FileResourceTable } from "@components";
import { router, usePage } from "@inertiajs/vue3";

export default {
    components: {
        FileResourceTable,
    },
    computed: {
        files: () => usePage().props.files,
        event: () => usePage().props.event.data,
    },
    methods: {
        downloadButtonClickHandler(bankRaport) {
            window.location.href = route('files.download', { 'file': bankRaport.file.id})
        },
        
    }
}
</script>
<template>
    <FileResourceTable
        caption="Выплаты (Файлы в банк)"
        fileChannel="payment.bank-reports"
        :hasErrorCollumn="false"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :columns="[
            {
                title: 'Банк',
                dataIndex: 'bank.name',
            },
            {
                title: 'Создан',
                type: 'datetime',
                dataIndex: 'created_at',
                width: '150px',
            },
        ]"
        :rowLinks="[
            {
                ico: 'download',
                onClick: downloadButtonClickHandler
            }
        ]"
        :actions="[
            {
                ico: 'landmark',
                onClick: goToBankReports
            }
        ]"
    />
</template>
