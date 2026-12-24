<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components:{
        Form,
    },
    computed: {
        bank: () => usePage().props.bank.data
    }
}
</script>

<template>
<Form
    type="resource"
    header="Редактировать запись (банк)"
    method="PUT"
    :action="route('administrate.banks.update', { bank: bank.id })"
    :inputs="[
        {
            type: 'string',
            name: 'number',
            label: 'Номер',
            value: bank.number,
        },
        {
            type: 'string',
            name: 'code',
            label: 'Код',
            value: bank.code,
        },
        {
            type: 'string',
            name: 'name',
            label: 'Наименование',
            value: bank.name,
        },
    ]"
/>
</template>
