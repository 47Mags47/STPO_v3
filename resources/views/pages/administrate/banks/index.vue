<script>
import { Table } from '@components';
import { usePage } from '@inertiajs/vue3';

export default {
    components: {
        Table
    },
    computed: {
        banks: () => usePage().props.banks
    }
}
</script>

<template>
    <Table
        type="main"
        header="Банки"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="banks.data"
        :meta="banks.meta"
        :columns="[
            {
                title: 'Код',
                dataIndex: 'code',
                width: '100px',
                hasSort: true
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort: true
            },
        ]"
    />
</template>
