<script>
import { useResourceTableStore }    from '@storage';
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
        tableHeadValues: {
            type: Array,
            default: () => []
        }
    },

    data() {
        return {
            currentSort: {},
            resourceTableStore: useResourceTableStore(),
        }
    },

    methods: {
        sortClickHandler(name) {
            if (!name)
                return;

            const direction = this.currentSort[name] === 'asc'
                ? 'desc'
                : 'asc'

            this.currentSort[name] = direction

            http.get(window.location.pathname, {
                    params: {
                        sort: {
                            [name]: direction
                        },
                    },
                    requestId: this.id
                })
                .then(function(response){
                    this.resourceTableStore.setData(this.id, response.data.data)
                    this.resourceTableStore.setMeta(this.id, response.data.meta)
                    this.resourceTableStore.setLinks(this.id, response.data.links)
                }.bind(this))
        },
    },
}
</script>


<template>
    <TableRow>
        <TableTh
            v-for="thValue in tableHeadValues"
            :class="{ 'column-filtered': thValue.hasFilter }"
            v-tooltip="thValue.hasFilter ? 'К таблице применён фильтр по этой колонке' : null"
        >
            <div
                v-if="![undefined, null, ''].includes(thValue.title)"
                class="size-full flex items-center justify-between"
                :class="{ 'cursor-pointer': thValue.hasSort }"
                @click="sortClickHandler(thValue.sortName)"
            >
                <span>
                    {{ thValue.title }}
                </span>

                <div class="column-indicators">
                    <Ico
                        v-if="thValue.hasFilter"
                        fill
                        type="funnel"
                    />
                    <Ico
                        v-if="thValue.hasSort"
                        type="triangle"
                        fill
                        :class="this.currentSort[thValue.sortName] === 'asc' ? '' : 'rotate-180'"
                    />
                </div>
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
