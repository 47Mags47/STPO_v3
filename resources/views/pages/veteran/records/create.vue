<script>
import { usePage }  from "@inertiajs/vue3";
import { Form }     from "@components";

export default {
    components: {
        Form,
    },

    data() {
        return {
            selectedUser: null
        }
    },

    computed: {
        report: () => usePage().props.report.data,
    }
};
</script>

<template>
    <Form
        header="Новая запись"
        sbm="Добавить"
        :action="route('veteran-work.records.store', { report: report.id} )"
        :inputs="[
            {
                type: 'number',
                name: 'amount',
                label: 'всего',
            },
            {
                type: 'number',
                name: 'online_form',
                label: 'Электронный вид',
            },
            {
                type: 'number',
                name: 'MFC',
                label: 'МФЦ',
            },
        ]"
    />
</template>
