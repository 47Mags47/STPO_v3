<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm } from '@components';

export default {
    components:{
        ResourceForm,
    },
    computed: {
        event: () => usePage().props.event.data
    }
}
</script>

<template>
<ResourceForm
    header="Новая запись (Файл в банк)"
    sbm="Сгенерировать"
    :action="route('payment.bank-reports.store', { event: event.id })"
    :inputs="[
        {
            type: 'singleSelectPopup',
<<<<<<< HEAD:resources/views/pages/payment/events/edit.vue
            name: 'payment_id',
            label: 'Выплата',
            header: 'Выплаты',
            url: route('api.administrate.payments.index'),
=======
            name: 'bank_id',
            label: 'Банк',
            caption: 'Банк',
            url: route('administrate.banks.index'),
>>>>>>> main:resources/views/pages/payment/bank-reports/create.vue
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
