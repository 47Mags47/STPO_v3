<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm } from '@components';
import { route } from 'ziggy-js';

export default {
    components:{
        ResourceForm,
    },
    computed: {
        bank_contract: () => usePage().props.bank_contract.data
    }
}
</script>

<template>
<ResourceForm
    header="Новая запись (Договора с банками)"
    method="PUT"
    :action="route('payment.bank-contracts.update', { bank_contract: bank_contract.id })"
    :inputs="[
        {
            type: 'string',
            label: 'Номер',
            name: 'number',
            value: bank_contract.number
        },
        {
            type: 'date',
            label: 'Дата заключения',
            name: 'signed_at',
            value: bank_contract.signed_at
        },
        {
            type: 'singleSelectPopup',
            label: 'Банк',
            name: 'bank_id',
            url: route('administrate.banks.index'),
            value: bank_contract.bank,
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
            value: bank_contract.template,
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
