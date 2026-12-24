<script>
import { Form }     from '@components';
import { usePage }  from '@inertiajs/vue3';
import { route }    from 'ziggy-js';

export default {
    components:{
        Form,
    },

    data() {
        return {
            isRecipient: false
        }
    },

    computed: {
        report: () => usePage().props.report.data
    },

    methods: {
        isRecipientCheckboxChangeHandler(e){
            this.isRecipient = e.target.checked
        }
    }
}
</script>

<template>
<Form
    type="resource"
    header="Новая запись (Получатель)"
    sbm="Добавить"
    :action="route('buh.deceased.recipients.store', { report: report.id })"
    :inputs="[
        {
            type: 'checkbox',
            label: 'Член семьи не получатель',
            name: 'is_recipient',
            onChange: isRecipientCheckboxChangeHandler
        },
        {
            type: 'string',
            label: 'Фамилия умершего',
            name: 'deceased_last_name'
        },
        {
            type: 'string',
            label: 'Имя умершего',
            name: 'deceased_first_name'
        },
        {
            type: 'string',
            label: 'Отчество умершего',
            name: 'deceased_middle_name'
        },
        {
            type: 'string',
            label: 'Фамилия члена семьи',
            name: 'famaly_member_last_name'
        },
        {
            type: 'string',
            label: 'Имя члена семьи',
            name: 'famaly_member_first_name'
        },
        {
            type: 'string',
            label: 'Отчество члена семьи',
            name: 'famaly_member_middle_name'
        },
        {
            type: 'string',
            label: 'Фамилия получателя',
            name: 'recipient_last_name',
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Имя получателя',
            name: 'recipient_first_name',
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Отчество получателя',
            name: 'recipient_middle_name',
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Счет',
            name: 'account'
        },
        {
            type: 'number',
            step: '0.01',
            label: 'Сумма',
            name: 'summ'
        },
    ]"
/>
</template>
