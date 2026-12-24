<script>
import { Table }    from '@components'
import { usePage }  from '@inertiajs/vue3';

export default {
    components: {
        Table
    },
    computed: {
        laws: () => usePage().props.laws
    }
}
</script>

<template>
    <Table
        type="main"
        header="Законы"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="laws.data"
        :meta="laws.meta"
        :columns="[
            {
                title: 'Номер',
                dataIndex: 'number',
                hasSort: true,
                width: '125px',
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort: true,
            },
        ]"
    />
</template>
