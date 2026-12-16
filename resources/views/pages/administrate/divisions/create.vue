<script>
import { usePage } from '@inertiajs/vue3';
import { ResourceForm } from '@components';

export default {
    components: {
        ResourceForm,
    },
    computed: {
        cities: () => usePage().props.cities?.data
    }
};
</script>

<template>
    <ResourceForm
        header="Новая запись (организация)"
        sbm="Добавить"
        :action="route('administrate.divisions.store')"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                placeholder: 'Введите наименование',
            },
            {
                type: 'singleSelect',
                name: 'city_id',
                label: 'Город',
                options: cities,
                placeholder: 'Выберите город',
            },
        ]"
    >
    </ResourceForm>
</template>
