<script>
import { router }                   from '@inertiajs/vue3';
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
            default: () => window.location.pathname
        },
        tableHeadValues: {
            type: Array,
            default: () => []
        },
        sort: {
            type: Object,
            default: () => ({})
        },
        url: {
            type: String,
            default: () => window.location.pathname
        },
    },

    data() {
        return {
            localSort: {}
        }
    },

    methods: {
        sortClickHandler(name) {
            if (!name)
                return

            const direction = this.localSort[name] === 'asc'
                ? 'desc'
                : 'asc'

            this.localSort[name] = direction

            this.isHttp
                ?   http.get(this.url, {
                        requestId: this.id,
                        params: {
                            sort: {
                                ...this.localSort
                            },
                        },
                    }.bind(this))
                :   router.reload({
                        data: {
                            sort: {
                                ...this.localSort
                            }
                        }
                    })
        },
    },

    watch: {
        sort: {
            deep: true,
            handler(val) {
                this.localSort = {...val}
            }
        }
    }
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
                        :class="this.localSort[thValue.sortName] === 'asc' ? '' : 'rotate-180'"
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
