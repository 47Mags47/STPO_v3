<script>
import { usePage }  from '@inertiajs/vue3';
import { DateTime } from 'luxon';
import { Table }    from '@components'

export default {
    components: {
        Table
    },

    computed: {
        date: () => usePage().props.date.data,
        reports: () => usePage().props.reports,
        dateString() {
            return DateTime.fromISO(this.date.in_date).setLocale('ru').toFormat('dd.MM.yyyy')
        }
    }
}
</script>

<template>
    <Table
        type="main"
        :header="`отчет на ${ dateString }`"
        :hasDeleteButton="true"
        :data="reports.data"
        :meta="reports.meta"
        :columns="[
            {
                title: 'Территория',
                dataIndex: 'division.name',
            },
            {
                title: 'Всего',
                dataIndex: 'all',
                hasSort: true
            },
            {
                title: 'В эл. виде',
                dataIndex: 'online',
                hasSort: true
            },
            {
                title: 'через МФЦ',
                dataIndex: 'MFC',
                hasSort: true
            },
        ]"
    />
</template>
