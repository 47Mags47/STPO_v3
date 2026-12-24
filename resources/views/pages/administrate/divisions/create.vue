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
                type: 'singleSelectPopup',
                name: 'city_id',
                label: 'Город',
                url: route('administrate.cities.index'),
                columns: [
                    {
                        title: 'Наименование',
                        dataIndex: 'name',
                        hasSort: true
                    }
                ]
            },
        ]"
    >
    </ResourceForm>
</template>
