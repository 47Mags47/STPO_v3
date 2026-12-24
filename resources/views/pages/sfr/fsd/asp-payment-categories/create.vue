<script>
import { usePage } from "@inertiajs/vue3";
import { Form } from "@components";

export default {
    components: {
        Form,
    },
    computed: {
        sfr_categories: () => usePage().props.sfr_categories,
    },
};
</script>

<template>
    <Form
        header="Новая запись (Категория АСП)"
        sbm="Добавить"
        :action="route('sfr.fsd.asp-payment-categories.store')"
        :inputs="[
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
            },
            {
                type: 'singleSelect',
                name: 'sfr_payment_category_id',
                label: 'Категория СФР',
                options: sfr_categories.data,
                hasSearch: true
            },
        ]"
    />
</template>
