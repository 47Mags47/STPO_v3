<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from '@components'

export default {
    components: {
        Table,
    },
    computed: {
        divisions: () => usePage().props.divisions,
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
        header="Организации"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :hasEditButton="true"
        :data="divisions.data"
        :meta="divisions.meta"
        :columns="[
            {
                title: 'Город',
                dataIndex: 'city.name',
                width: '350px',
                rowspan: (row, index, data) => {
                    const cityName = row.city.name

                    if (index > 0 && data[index - 1].city.name === cityName)
                        return 0

                    let count = 1

                    for (let i = index + 1; i < data.length; i++) {
                        if (data[i].city.name !== cityName) break
                        count++
                    }

                    return count;
                },
                hasSort: true,
                sortIndex: 'city.name'
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
                hasSort: true,
            }
        ]"
    />
</template>
