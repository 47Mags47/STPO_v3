<script>
import { usePage }  from '@inertiajs/vue3';
import { Form }     from '@components';

export default {
    components: {
        Form,
    },
    data() {
        const city = usePage().props.city.data;

        return { city };
    },
};
</script>

<template>
    <Form
        header="Редактировать запись (город)"
        sbm="Сохранить"
        method="put"
        :action="route('administrate.cities.update', { city: city.id })"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
                value: city.name,
                placeholder: city.name,
            },
        ]"
    />
</template>
