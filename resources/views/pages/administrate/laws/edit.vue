<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components:{
        Form,
    },
    computed: {
        law: () => usePage().props.law.data
    },
}
</script>

<template>
<Form
    type="resource"
    header="Редактировать запись (закон)"
    method="PUT"
    :action="route('administrate.laws.update', { law: law.id })"
    :inputs="[
        {
            type: 'string',
            name: 'number',
            label: 'номер',
            value: law.number,
        },
        {
            type: 'text',
            name: 'name',
            label: 'Наименование',
            value: law.name,
        },
    ]"
/>
</template>
