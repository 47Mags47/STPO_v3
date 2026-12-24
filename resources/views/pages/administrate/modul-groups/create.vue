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
        type="resource"
        header="Новая запись (Группа модулей)"
        sbm="Добавить"
        :action="route('administrate.modul-groups.store')"
        :inputs="[
            {
                type: 'string',
                name: 'code',
                label: 'Код',
                placeholder: 'Введите код',
            },
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                placeholder: 'Введите наименование',
            },
        ]"
    />
</template>
