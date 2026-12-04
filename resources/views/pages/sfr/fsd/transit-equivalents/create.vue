<script>
import { usePage } from "@inertiajs/vue3";
import { ResourceForm } from "@components";

export default {
    components: {
        ResourceForm,
    },
    computed: {
        categories: () => usePage().props.categories.data,
    },
};
</script>

<template>
    <ResourceForm
        header="Новая запись (эквивалент по проезду)"
        sbm="Добавить"
        :action="route('sfr.fsd.transit-equivalents.store')"
        :inputs="[
            {
                type: 'singleSelect',
                name: 'category_id',
                label: 'Категория',
                options: categories,
                hasSearch: true
            },
            {
                type: 'number',
                step: '0.01',
                name: 'equivalent',
                label: 'Сумма',
            },
            {
                type: 'date',
                name: 'date_start',
                label: 'Дата начала',
            },
            {
                type: 'date',
                name: 'date_end',
                label: 'Дата окончания',
            },
        ]"
    />
</template>
