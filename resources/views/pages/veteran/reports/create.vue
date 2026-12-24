<script>
import { usePage }  from '@inertiajs/vue3';
import { DateTime } from 'luxon';
import { Form }     from '@components';

export default {
    components:{
        Form,
    },

    computed: {
        date: () => usePage().props.date.data,
        current_user: () => usePage().props.current_user.data,
        dateString() {
            return DateTime.fromISO(this.date.in_date).setLocale('ru').toFormat('dd.MM.yyyy')
        },
        formName() {
            return 'Отчет по количеству заявлений на присвоение звания "Ветеран труда" на '
                + this.dateString
                + ' от '
                + this.current_user.current_division.name
        }
    }
}
</script>

<template>
<Form
    :header="formName"
    :action="route('veteran.reports.store', { date: date.id })"
    :inputs="[
        {
            type: 'number',
            name: 'all',
            label: 'Всего',
        },
        {
            type: 'number',
            name: 'online',
            label: 'В электронном виде',
        },
        {
            type: 'number',
            name: 'MFC',
            label: 'Через МФЦ',
        },
    ]"
/>
</template>
