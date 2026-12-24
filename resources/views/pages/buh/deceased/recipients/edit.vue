<script>
import { Form }     from '@components';
import { usePage }  from '@inertiajs/vue3';
import { route }    from 'ziggy-js';

export default {
    components:{
        Form,
    },

    computed: {
        report: () => usePage().props.report.data,
        recipient: () => usePage().props.recipient.data,
    },

    data() {
        return {
            isRecipient: false
        }
    },

    methods: {
        isRecipientCheckboxChangeHandler(e) {
            this.isRecipient = e.target.checked
        }
    },

    mounted() {
        this.isRecipient = this.recipient.is_recipient
        console.log(this.recipient.is_recipient)
    }
}
</script>

<template>
<Form
    type="resource"
    header="Редактировать запись (Получатель)"
    method="PUT"
    :action="route('buh.deceased.recipients.update', { report: report.id, recipient: recipient.id })"
    :inputs="[
        {
            type: 'checkbox',
            label: 'Детские',
            name: 'is_recipient',
            checked: recipient.is_recipient,
            onChange: isRecipientCheckboxChangeHandler
        },
        {
            type: 'string',
            label: 'Фамилия умершего',
            name: 'deceased_last_name',
            value: recipient.deceased_last_name
        },
        {
            type: 'string',
            label: 'Имя умершего',
            name: 'deceased_first_name',
            value: recipient.deceased_first_name
        },
        {
            type: 'string',
            label: 'Отчество умершего',
            name: 'deceased_middle_name',
            value: recipient.deceased_middle_name
        },
        {
            type: 'string',
            label: 'Фамилия члена семьи',
            name: 'famaly_member_last_name',
            value: recipient.famaly_member_last_name
        },
        {
            type: 'string',
            label: 'Имя члена семьи',
            name: 'famaly_member_first_name',
            value: recipient.famaly_member_first_name
        },
        {
            type: 'string',
            label: 'Отчество члена семьи',
            name: 'famaly_member_middle_name',
            value: recipient.famaly_member_middle_name
        },
        {
            type: 'string',
            label: 'Фамилия получателя',
            name: 'recipient_last_name',
            value: recipient.recipient_last_name,
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Имя получателя',
            name: 'recipient_first_name',
            value: recipient.recipient_first_name,
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Отчество получателя',
            name: 'recipient_middle_name',
            value: recipient.recipient_middle_name,
            disabled: !isRecipient
        },
        {
            type: 'string',
            label: 'Счет',
            name: 'account',
            value: recipient.account
        },
        {
            type: 'number',
            step: '0.01',
            label: 'Сумма',
            name: 'summ',
            value: recipient.summ
        },
    ]"
/>
</template>
