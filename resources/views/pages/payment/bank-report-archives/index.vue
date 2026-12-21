<script>
import { FileResourceTable } from "@components";
import { router, usePage } from "@inertiajs/vue3";
import { route } from "ziggy-js";

export default {
    components: {
        FileResourceTable,
    },
    computed: {
        event: () => usePage().props.event.data,
    },
    methods: {
        createbuttonClickHandler(){
            const confirmed = window.confirm(
                'Вы действительно хотите переформировать все отчёты и сформировать архив? Текущие отчёты будут удалены.'
            )

            if (!confirmed)
                return

            router.post(route('payment.bank-report-archives.store', { event: this.event.id }))
        },
        downloadButtonClickHandler(archive) {
            window.location.href = route('files.download', { file: archive.file.id })
        },
    },
}
</script>
<template>
    <FileResourceTable
        header="Выплаты (Архивы отчётов в банки)"
        fileChannel="payment.bank-report-archives"
        :hasErrorCollumn="false"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :onCreateButtonClick="createbuttonClickHandler"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'name',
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
                onClick: downloadButtonClickHandler,
                isVisible: (archive) => archive.file.status.code === 'ok'
            }
        ]"
    />
</template>
