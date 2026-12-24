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
    setup() {
        const columns = [
            {
                title: "Наименование",
                dataIndex: "name",
            },
        ];
        return { columns };
    },
};
</script>

<template>
    <Table
        type="main"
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
