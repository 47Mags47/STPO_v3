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
        :header="`отчет на ${ dateString }`"
        :hasDeleteButton="true"
        :data="reports.data"
        :meta="reports.meta"
        :columns="[
            {
                title: 'Территория',
                dataIndex: 'division.name',
                filterName: 'division_id'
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
        :filters="[
            {
                type: 'multiSelectPopupFilter',
                name: 'division_id',
                labelKey: 'name',
                header: 'Организации',
                label: 'Организация: выбрано -',
                caption: 'Организации',
                url: route('administrate.divisions.index'),
                columns: [
                    {
                        title: 'Город',
                        dataIndex: 'city.name',
                        width: '350px',
                        rowspan: (row, index, data) => {
                            const cityName = row.city.name

                            if (index > 0 && data[index - 1].city.name === cityName)
                                return 0

                            let count = 1

                            for (let i = index + 1; i < data.length; i++) {
                                if (data[i].city.name !== cityName) break
                                count++
                            }

                            return count;
                        },
                    },
                    {
                        title: 'наименование',
                        dataIndex: 'name',
                    },
                ]
            },
            {
                type: 'numberBetweenFilter',
                label: 'Всего',
                name: 'all',
            },
            {
                type: 'numberBetweenFilter',
                label: 'В эл. виде',
                name: 'online',
            },
            {
                type: 'numberBetweenFilter',
                label: 'через МФЦ',
                name: 'MFC',
            },
        ]"
    />
</template>
