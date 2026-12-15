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
            name: 'bank_id',
            label: 'Банк',
            caption: 'Банк',
            url: route('administrate.banks.index'),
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
