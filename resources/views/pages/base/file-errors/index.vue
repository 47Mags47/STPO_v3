<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
    },

    computed: {
        errors: () => usePage().props.errors,
    },
};
</script>

<template>
    <Table
        type="main"
        header="Ошибки файла"
        :data="errors.data"
        :meta="errors.meta"
        :columns="[
            {
                title: 'Описание',
                dataIndex: 'error',
            },
        ]"
    />
</template>
