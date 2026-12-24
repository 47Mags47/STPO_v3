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
        header="Новая запись (Файлы проезда)"
        sbm="Добавить"
        :action="route('sfr.fsd.transit-files.store')"
        :inputs="[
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
            {
                type: 'bigFile',
                name: 'file_id',
                label: 'Файл',
            },
        ]"
    />
</template>
