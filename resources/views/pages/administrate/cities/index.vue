<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from '@components'

export default {
    components: {
        Table,
    },

    computed: {
        cities: () => usePage().props.cities,
    },
};
</script>

<template>
    <Table
        header="Города"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="cities.data"
        :meta="cities.meta"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort: true
            }
        ]"
    />
</template>
