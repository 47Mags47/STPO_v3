<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components: {
        Form,
    },
    data() {
        const groups = usePage().props.groups.data;

        return { groups };
    },
};
</script>

<template>
    <Form
        type="resource"
        header="Новая запись (Темы обращений)"
        sbm="Добавить"
        :action="route('appeal.themes.store')"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                placeholder: 'Введите наименование',
            },
            {
                type: 'singleSelect',
                name: 'group_id',
                label: 'Группа',
                options: groups,
            },
            {
                type: 'checkbox',
                name: 'is_default',
                label: 'Установить по умолчанию',
            },
        ]"
    />
</template>
