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
    type="resource"
    header="Новая запись (закон)"
    sbm="Добавить"
    :action="route('administrate.laws.store')"
    :inputs="[
        {
            type: 'string',
            name: 'number',
            label: 'номер',
        },
        {
            type: 'text',
            name: 'name',
            label: 'Наименование',
        },
    ]"
/>
</template>
