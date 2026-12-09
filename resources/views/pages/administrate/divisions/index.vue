<script>
import { usePage } from "@inertiajs/vue3";
import { ResourceTable } from '@components'

export default {
    components: {
        ResourceTable,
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
    <ResourceTable
        caption="Организации"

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
                    const previous = data[index - 1]

                    if (previous?.city.id === row.city.id) {
                        return 0
                    }

                    return data.filter(item => item.city.id === row.city.id).length
                },
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            }
        ]"
    />
</template>
