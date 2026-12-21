<script>
import { Table }    from '@components'
import { usePage }  from '@inertiajs/vue3';

export default {
    components: {
        Table
    },
    computed: {
        types: () => usePage().props.types,
    }
}
</script>

<template>
    <Table
        type="main"
        header="Источники финансирования"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasDeleteButton="true"
        :data="types.data"
        :meta="types.meta"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
            {
                title: 'Наименование в ASP',
                dataIndex: 'asp_name',
            },
            {
                title: 'Код FSD',
                dataIndex: 'sfr_fsd_code',
                width: '100px',
            },
        ]"
    />
</template>
