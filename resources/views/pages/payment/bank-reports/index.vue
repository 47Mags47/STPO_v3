<script>
import { FileResourceTable } from "@components";
import { router, usePage } from "@inertiajs/vue3";
import { route } from "ziggy-js";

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
        goToArchives(){
            // router.visit(route('payment.bank-report-archives.index', {
            //     event: this.event.id,
            // }))


            if (!window.confirm('Вы действительно хотите переформировать все отчёты и сформировать архив? Текущие отчёты будут удалены.'))
                return

            router.post(route('payment.bank-report-archives.store', { event: this.event.id }))
        }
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
            },
        ]"
        :actions="[
            {
                ico: 'file-zipper',
                onClick: goToArchives
            }
        ]"
    />
</template>
