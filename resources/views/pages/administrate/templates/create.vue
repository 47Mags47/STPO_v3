<script>
import { usePage } from "@inertiajs/vue3";
import ResourceForm from "./../../../components/forms/ResourceForm.vue";

export default {
    components: {
        ResourceForm,
    },
};
</script>

<template>
    <ResourceForm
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
    >
    </ResourceForm>
</template>
