<script>
import { useNewResourceTableStore }    from '@storage';
import TableRow                     from '../../components/TableRow.vue';
import TableTh                      from '../../components/TableTh.vue';
import Ico                          from '../../../../other/Ico.vue';

export default {
    components: {
        TableRow,
        TableTh,
        Ico,
    },

    props: {
        id: {
            type: String,
            default: `resource-table:${window.location.pathname}`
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

    data() {
        return {
            resourceTableStore: useNewResourceTableStore(),
        }
    },

    computed: {
        tableHeadValues() {
            let values = []

            // COLUMNS
            this.columns.forEach(column => {
                values.push({ title: column.title})
            })

            // BUTTONS
            if (this.deleteButton.visible)
                values.push('')
            if (this.showButton.visible)
                values.push('')
            if (this.editButton.visible)
                values.push('')

            // ROWLINKS
            this.rowLinks.forEach(link => {
                values.push('')
            })

            console.log(values)
            return values
        }
    }
}
</script>


<template>
    <TableRow>
        <TableTh v-for="thValue in tableHeadValues">
            <div class="size-full flex items-center justify-between">
                <span>
                    {{ thValue.title }}
                </span>
            </div>
        </TableTh>
    </TableRow>
</template>

<style lang="sass" scoped>
.column-indicators
    display: flex
    gap: 5px

    .ico-container
        width: 1.1rem
        color: var(--table-head-indicator)
</style>
