<script>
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
    header="Новая запись (Распоряжения)"
    sbm="Добавить"
    :action="route('buh.deceased.reports.store')"
    :inputs="[
        {
            type: 'string',
            label: 'Наименование файла',
            name: 'number'
        },
    ]"
/>
</template>
