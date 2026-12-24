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
        header="Новая запись (Шаблон)"
        sbm="Добавить"
        :action="route('administrate.templates.store')"
        :inputs="[
            {
                type: 'text',
                name: 'description',
                label: 'Описание',
            },
            {
                name: 'writer',
                label: 'Класс',
            },
            {
                type: 'bigFile',
                name: 'file_id',
                label: 'Файл шалона',
            },
        ]"
    />
</template>
