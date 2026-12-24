<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components:{
        Form,
    },
    computed: {
        laws: () => usePage().props.laws.data
    }
}
</script>

<template>
<Form
    type="resource"
    header="Новая запись (выплата)"
    sbm="Добавить"
    :action="route('administrate.payments.store')"
    :inputs="[
        {
            type: 'string',
            name: 'code',
            label: 'Код',
        },
        {
            type: 'number',
            name: 'kbk',
            label: 'КБК',
        },
        {
            type: 'string',
            name: 'name',
            label: 'Наименование',
        },
        {
            type: 'singleSelect',
            name: 'law_id',
            label: 'Закон',
            options: laws,
        }
    ]"
/>
</template>
