<script>
import { Form }  from '@components';
import { route } from 'ziggy-js';

export default {
    components:{
        Form,
    },
}
</script>

<template>
<Form
    type="resource"
    header="Новая запись (Распоряжения)"
    sbm="Добавить"
    :action="route('buh.deceased.reports.store')"
    :inputs="[
        {
            type: 'string',
            label: 'Наименование файла',
            name: 'name'
        },
    ]"
/>
</template>
