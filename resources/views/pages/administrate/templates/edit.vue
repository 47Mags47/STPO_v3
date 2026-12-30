<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components: {
        Form,
    },
    computed: {
        template: () => usePage().props.template.data,
    }
};
</script>

<template>
    <Form
        type="resource"
        header="Редактировать запись (Шаблон)"
        method="PUT"
        :action="route('administrate.templates.update', { template: template.id })"
        :inputs="[
            {
                type: 'text',
                name: 'description',
                label: 'Описание',
                value: template.description
            },
            {
                name: 'writer',
                label: 'Класс',
                value: template.writer
            },
            {
                type: 'bigFile',
                name: 'file_id',
                label: 'Файл шаблона',
                placeholder: 'test'
            },
        ]"
    />
</template>
