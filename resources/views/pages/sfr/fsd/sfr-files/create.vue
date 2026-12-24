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
        header="Новая запись (Файл)"
        sbm="Добавить"
        :action="route('sfr.fsd.sfr-files.store')"
        :inputs="[
            {
                type: 'month',
                name: 'in_date',
                label: 'Месяц',
            },
            {
                type: 'bigFile',
                name: 'file_id',
                label: 'Файл',
            },
        ]"
    />
</template>
