<script>
import ResourceTable from '../../../components/table/types/new_ResourceTable/ResourceTable.vue';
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
    <ResourceTable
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
