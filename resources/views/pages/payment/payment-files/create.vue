<script>
import { usePage } from "@inertiajs/vue3";
import { Form } from "@components";

export default {
    components: {
        Form
    },
    computed: {
        banks: () => usePage().props.banks.data,
        event: () => usePage().props.event.data,
    },
    methods: {
        hasPermission
    }
}
</script>

<template>
    <Form
        header="Новая запись (Файл)"
        sbm="Добавить"
        :action="route('payment.payment-files.store', { event: event.id })"
        :inputs="[
            {
                type: 'singleSelectPopup',
                name: 'event_id',
                label: 'Выплата:',
                caption: 'Выплаты',
                url: route('payment.events.index'),
                labelKey: 'payment.name',
                columns: [
                    {
                        title: 'Дата',
                        type: 'date',
                        dataIndex: 'in_date',
                        rowspan: (row, index, data) => {
                            const in_date = row.in_date

                            if (index > 0 && data[index - 1].in_date === in_date)
                                return 0

                            let count = 1

                            for (let i = index + 1; i < data.length; i++) {
                                if (data[i].in_date !== in_date) break
                                count++
                            }

                            return count;
                        },
                    },
                    {
                        title: 'код',
                        dataIndex: 'payment.code',
                    },
                    {
                        title: 'Наименование',
                        dataIndex: 'payment.name',
                    },
                ]
            },
            {
                type: 'singleSelectPopup',
                name: 'bank_id',
                label: 'Банк:',
                caption: 'Банки',
                url: route('administrate.banks.index'),
                columns: [
                    {
                        title: 'Код',
                        dataIndex: 'code',
                        width: '150px'
                    },
                    {
                        title: 'Номер',
                        dataIndex: 'number',
                        width: '150px',
                    },
                    {
                        title: 'Наименование',
                        dataIndex: 'name',
                    },
                ]
            },
            {
                type: 'singleSelectPopup',
                name: 'division_id',
                label: 'Организация:',
                header: 'Организации',
                url: route('administrate.divisions.index'),
                hidden: !(hasPermission('payment_admin') && !hasPermission('payment_worker')),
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
                type: 'bigFiles',
                name: 'file_ids',
                label: 'Файлы на выплату:',
            },
        ]"
    />
</template>
