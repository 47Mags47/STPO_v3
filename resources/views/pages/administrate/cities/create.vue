<script>
import { Form } from '@components';

export default {
    components: {
        Form,
    },
};
</script>

<template>
    <Form
        header="Новая запись (город)"
        sbm="Добавить"
        :action="route('administrate.cities.store')"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                placeholder: 'Введите наименование',
            },
        ]"
    />
</template>
