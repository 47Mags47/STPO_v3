<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm } from '@components';

export default {
    components:{
        ResourceForm,
    },
    computed: {
        event: () => usePage().props.event.data,
    }
}
</script>

<template>
<ResourceForm
    header="Редактировать запись (Календарь выплат)"
    method="PUT"
    :action="route('payment.events.update', { event: event.id })"
    :inputs="[
        {
            type: 'date',
            name: 'in_date',
            label: 'Дата',
            value: event.in_date
        },
        {
            type: 'singleSelectPopup',
            name: 'payment_id',
            label: 'Выплата',
            caption: 'Выплаты',
            url: route('api.administrate.payments.index'),
            hasSearchInput: true,
            value: event.payment,
            columns: [
                {
                    title: 'Код',
                    dataIndex: 'code',
                    width: '150px'
                },
                {
                    title: 'КБК',
                    dataIndex: 'kbk',
                    width: '200px',
                },
                {
                    title: 'Наименование',
                    dataIndex: 'name',
                },
            ]
        },
    ]"
/>
</template>
