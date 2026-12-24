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
    header="Новая запись (банк)"
    sbm="Добавить"
    :action="route('administrate.banks.store')"
    :inputs="[
        {
            type: 'string',
            name: 'number',
            label: 'Номер',
        },
        {
            type: 'string',
            name: 'code',
            label: 'Код',
        },
        {
            type: 'string',
            name: 'name',
            label: 'Наименование',
        },
    ]"
/>
</template>
