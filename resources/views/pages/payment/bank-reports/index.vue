<script>
import { router, usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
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
            if (!window.confirm('Вы действительно хотите переформировать все отчёты и сформировать архив? Текущие отчёты будут удалены.'))
                return

            router.post(route('payment.bank-report-archives.store', { event: this.event.id }))
        }
    }
}
</script>
<template>
    <Table
        type="file"
        caption="Выплаты (Файлы в банк)"
        fileChannel="payment.bank-reports"
        :hasErrorCollumn="false"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :columns="[
            {
                title: 'Банк',
                dataIndex: 'bank.name',
                hasSort: true
            },
            {
                title: 'Создан',
                type: 'datetime',
                dataIndex: 'created_at',
                width: '150px',
                hasSort: true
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
