<script>
import { ResourceForm } from "@components";
import { usePage } from "@inertiajs/vue3";

export default {
    components: {
        ResourceForm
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
    <ResourceForm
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
                hasSearchInput: true,
                labelKey: 'payment.name',
                columns: [
                    {
                        title: 'Дата',
                        type: 'date',
                        dataIndex: 'in_date',
                        rowspan: (row, index, data) => {
                            const previous = data[index - 1]

                            if (previous?.in_date === row.in_date) {
                                return 0
                            }

                            return data.filter(item => item.in_date === row.in_date).length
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
<<<<<<< HEAD
                label: 'Банк',
                header: 'Банки',
                url: route('api.administrate.banks.index'),
=======
                label: 'Банк:',
                caption: 'Банки',
                url: route('administrate.banks.index'),
>>>>>>> main
                hasSearchInput: true,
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
                caption: 'Организации',
                url: route('administrate.divisions.index'),
                hidden: !(hasPermission('payment_admin') && !hasPermission('payment_worker')),
                columns: [
                    {
                        title: 'Город',
                        dataIndex: 'city.name',
                        width: '350px',
                        rowspan: (row, index, data) => {
                            const previous = data[index - 1]

                            if (previous?.city.id === row.city.id) {
                                return 0
                            }

                            return data.filter(item => item.city.id === row.city.id).length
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
