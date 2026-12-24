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
        header="Новая запись (Категория СФР)"
        sbm="Добавить"
        :action="route('sfr.fsd.sfr-payment-categories.store')"
        :inputs="[
            {
                type: 'string',
                name: 'pay_number',
                label: 'Признак',
            },
            {
                type: 'string',
                name: 'name',
                label: 'Наименование',
            },
        ]"
    />
</template>
