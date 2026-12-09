<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm } from '@components';
import { route } from 'ziggy-js';

export default {
    components:{
        ResourceForm,
    },
}
</script>

<template>
<ResourceForm
    header="Новая запись (Договора с банками)"
    sbm="Добавить"
    :action="route('payment.bank-contracts.store')"
    :inputs="[
        {
            type: 'string',
            label: 'Номер',
            name: 'number'
        },
        {
            type: 'date',
            label: 'Дата заключения',
            name: 'signed_at',
        },
        {
            type: 'singleSelectPopup',
            label: 'Банк',
            name: 'bank_id',
            url: route('administrate.banks.index'),
            columns: [
                {
                    title: 'Код',
                    dataIndex: 'code'
                },
                {
                    title: 'Номер',
                    dataIndex: 'number'
                },
                {
                    title: 'Наименование',
                    dataIndex: 'name'
                }
            ]
        },
        {
            type: 'singleSelectPopup',
            label: 'Шаблон',
            name: 'template_id',
            url: route('administrate.templates.index'),
            labelKey: 'description',
            columns: [
                {
                    title: 'Описание',
                    dataIndex: 'description'
                },
            ]
        },
    ]"
/>
</template>
