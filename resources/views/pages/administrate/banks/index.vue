<script>
import { Table } from '@components';
import { usePage } from '@inertiajs/vue3';

export default {
    components: {
        ResourceTable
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
        :createButton="{ visible: true }"
        :deleteButton="{ visible: true }"
        :hasEditButton="{ visible: true }"
        :data="banks.data"
        :meta="banks.meta"
        :columns="[
            {
                title: 'Код',
                dataIndex: 'code',
                width: '100px'
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
        ]"
    />
</template>
