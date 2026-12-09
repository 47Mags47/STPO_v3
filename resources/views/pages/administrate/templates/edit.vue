<script>
import { usePage } from "@inertiajs/vue3";
import ResourceForm from "./../../../components/forms/ResourceForm.vue";

export default {
    components: {
        ResourceForm,
    },
    computed: {
        template: () => usePage().props.template.data,
    }
};
</script>

<template>
    <ResourceForm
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
    >
    </ResourceForm>
</template>
