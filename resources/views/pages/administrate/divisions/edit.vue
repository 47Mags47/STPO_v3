<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components: {
        Form,
    },
    data() {
        const division = usePage().props.division.data;
        const cities   = usePage().props.cities.data;

        return { division, cities };
    },
};
</script>

<template>
    <Form
        type="resource"
        header="Редактировать запись (организация)"
        sbm="Сохранить"
        method="put"
        :action="route('administrate.divisions.update', { division: division.id })"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                value: division.name,
                placeholder: division.name,
            },
            {
                type: 'singleSelectPopup',
                name: 'city_id',
                label: 'Город',
                url: route('administrate.cities.index'),
                value: division.city,
                columns: [
                    {
                        title: 'Наименование',
                        dataIndex: 'name',
                        hasSort: true
                    }
                ]
            },
        ]"
    />
</template>
