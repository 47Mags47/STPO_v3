<script>
import BaseTable from '../../BaseTable.vue';
import ResourceTableHead from './components/ResourceTableHead.vue';

export default {
    components: {
        BaseTable,

        ResourceTableHead,
    },

    props: {
        // DEFAULT
        id: {
            type: String,
            default: () => `resource-table:${window.location.href}`
        },
        data: {
            type: Array,
            default: () => ([])
        },
        meta: {
            type: Object,
            default: () => ({})
        },
        links: {
            type: Object,
            default: () => ({})
        },

        // PARAMS
        columns: {
            type: Array,
            default: () => ([])
        },
        rowLinks: {
            type: Array,
            default: () => ([])
        },

        // BUTTONS
        createButton: {
            type: Object,
            default: () => ({
                visible: false,
                ico: 'plus',
                handler: () => { }
            })
        },
        showButton: {
            type: Object,
            default: () => ({
                visible: false,
                ico: 'arrow-up',
                handler: () => { }
            })
        },
        editButton: {
            type: Object,
            default: () => ({
                visible: false,
                ico: 'pen',
                handler: () => { }
            })
        },
        deleteButton: {
            type: Object,
            default: () => ({
                visible: false,
                ico: 'trash',
                handler: () => { }
            })
        },
    },
}
</script>

<template>
    <BaseTable v-bind="$attrs" class="resource-table">
        <template v-if="data.length > 0" #thead>
            <ResourceTableHead
                :id
                :columns
                :rowLinks
                :showButton
                :editButton
                :deleteButton
            />
        </template>

        <template #tbody>
            <tr v-for="bank in data">
                <td>{{ bank.number }}</td>
                <td>{{ bank.name }}</td>
            </tr>
        </template>
    </BaseTable>
</template>

<style lang="sass" scoped>

</style>
