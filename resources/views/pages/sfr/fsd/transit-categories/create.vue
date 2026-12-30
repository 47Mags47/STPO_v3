<script>
import { Form } from "@components";

export default {
    components: {
        Form,
    },
};
</script>

<template>
    <Form
        header="Новая запись (Категория проезда)"
        sbm="Добавить"
        :action="route('sfr.fsd.transit-categories.store')"
        :inputs="[
            {
                type: 'number',
                name: 'wp_category_id',
                label: 'wp ID',
            },
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
            },
        ]"
    />
</template>
