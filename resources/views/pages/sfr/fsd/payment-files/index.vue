<script>
import { Table } from "@components";

export default {
    components: {
        Table,
    },
}
</script>

<template>
    <Table
        type="file"
        header="Федеральная социальная доплата (Файлы выплат)"
        fileChannel="sfr.fsd.payment-files"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :columns="[
            {
                title: 'Месяц',
                dataIndex: 'in_date',
                width: '125px',
                hasSort: true,
            },
            {
                title: 'Наименование',
                dataIndex: 'file.name',
                hasSort: true,
            },
            {
                title: 'Загружено',
                dataIndex: 'payments.count',
                width: '125px',
                position: 'center-left'
            },
            {
                title: 'Ошибок',
                dataIndex: 'file.errors',
                width: '125px',
                position: 'center-left',
                hasSort: true,
            },
        ]"
        :filters="[
            {
                type: 'monthFilter',
                label: 'Месяц',
                name: 'in_date'
            },
            {
                type: 'numberBetweenFilter',
                label: 'Ошибки',
                name: 'file.errors',
            }
        ]"
    />
</template>
