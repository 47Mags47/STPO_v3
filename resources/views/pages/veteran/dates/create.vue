<script>
import { Form } from '@components';

export default {
    components:{
        Form,
    },
}
</script>

<template>
<Form
    header="Новая запись (дата отчета)"
    sbm="Добавить"
    :action="route('veteran.dates.store')"
    :inputs="[
        {
            type: 'date',
            name: 'in_date',
            label: 'Дата',
        },
        {
            type: 'checkbox',
            name: 'is_active',
            label: 'Активно',
        },
    ]"
/>
</template>
