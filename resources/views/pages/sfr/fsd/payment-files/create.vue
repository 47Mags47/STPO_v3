<script>
import { usePage } from "@inertiajs/vue3";
import { Form } from "@components";

export default {
    components: {
        Form
    },
}
</script>

<template>
    <Form
        header="Новая запись (Файл)"
        sbm="Добавить"
        :action="route('sfr.fsd.payment-files.store', { sfrFile: route().params.sfrFile })"
        :inputs="[
            {
                type: 'month',
                name: 'in_date',
                label: 'На дату',
            },
            {
                type: 'bigFiles',
                name: 'file_ids',
                label: 'Файл',
            },
        ]"
    />
</template>
