<script>
import { defineAsyncComponent, toRaw }     from 'vue';
import { router }                   from '@inertiajs/vue3';
import BaseTable                    from '../../BaseTable.vue';
import ResourceTableToolbarLeft     from './components/ResourceTableToolbarLeft.vue';
import ResourceTableToolbarRight    from './components/ResourceTableToolbarRight.vue';
import ResourceTableFilters         from './components/ResourceTableFilters.vue';
import ResourceTableBody            from './components/ResourceTableBody.vue';
import ResourceTableHead            from './components/ResourceTableHead.vue';
import LoadingOverlay               from '../../../other/LoadingOverlay.vue';

export default {
    inheritAttrs: false,
    provide() {
        return {
            query:      this.query,
        }
    },
    components: {
        BaseTable,
        ResourceTableToolbarLeft,
        ResourceTableToolbarRight,
        ResourceTableFilters,
        ResourceTableBody,
        ResourceTableHead,
        LoadingOverlay,

        TablePaginator:                    defineAsyncComponent(() => import("../components/paginator/TablePaginator.vue")),
    },

    props: {
        // DEFAULT
        id: {
            type: String,
            default: () => window.location.href
        },
        url: {
            type: String,
            default: () => window.location.href
        },

        // BUTTONS
        hasCreateButton: {
            type: Boolean,
            default: false,
        },
        hasShowButton: {
            type: [Boolean, Function],
            default: false,
        },
        hasEditButton: {
            type: [Boolean, Function],
            default: false,
        },
        hasDeleteButton: {
            type: [Boolean, Function],
            default: false,
        },
        hasDeleteWarningPopup: {
            type: [Boolean, Function],
            default: true,
        },
        hasSearchInput: {
            type: [Boolean, Function],
            default: true
        },
        showButtonIco: {
            type: [String, Function],
            default: 'arrow-up'
        },
        editButtonIco: {
            type: [String, Function],
            default: 'pen'
        },
        deleteButtonIco: {
            type: [String, Function],
            default: 'trash'
        },

        // HANDLERS
        onCreateButtonClick: {
            type: Function,
            default: () => {
                let url = new URL(location.href)
                router.visit(url.origin + url.pathname + '/create')
            }
        },
        onShowButtonClick: {
            type: Function,
            default: (row) => {
                let url = new URL(location.href)
                router.visit(url.origin + url.pathname + '/' + row.id)
            }
        },
        onEditButtonClick: {
            type: Function,
            default: (row) => {
                let url = new URL(location.href)
                router.visit(url.origin + url.pathname + '/' + row.id + '/edit')
            }
        },
        onDeleteButtonClick: {
            type: Function,
            default: (row, params={}) => {
                let url = new URL(location.href)
                router.delete(url.origin + url.pathname + '/' + row.id,
                    {
                        data: params,
                    }
                );
            }
        },
        onSearchInput: {
            type: Function,
            default: null
        },
        onRowClick: {
            type: Function,
            default: () => {}
        },

        // DATA
        columns: {
            type: Array,
            default: () => []
        },
        data: {
            type: Array,
            default: null
        },
        meta: {
            type: Object,
            default: () => ({ current_page: 1, last_page: 1 })
        },
        links: {
            type: Object,
            default: () => ({})
        },
        filters: {
            type: Array,
            default: () => [],
        },
        channels: {
            type: Array,
            default: () => []
        },

        // OTHER
        actions: {
            type: Array,
            default: () => [],
        },
        rowLinks: {
            type: Array,
            default: () => [],
        },
        rowClasses: {
            type: [Array, String, Function, Object],
            default: null
        },
    },

    data() {
        return {
            localTable: {
                data: [],
                meta: {},
                links: {},
                filters: {},
                search: '',
            }
        }
    },

    methods: {
        subscribeChannels() {
            this.channels.forEach(channel => {
                if (channel.enabled === false)
                    return;

                if (!channel.name || !channel.event || !channel.onEvent) {
                    console.error('Неверная конфигурация Echo-канала:', channel);
                    return;
                }

                const echoChannel = channel.private
                    ? Echo.private(channel.name)
                    : Echo.channel(channel.name);

                echoChannel.listen(channel.event, channel.onEvent);
            });
        },

        unsubscribeChannels() {
            this.channels.forEach(channel => {
                Echo.leave(channel.name);
            });
        },

        query(params = {}, preserveState=true, onResponse = () => {}) {
            if (Object.hasOwn(params, 'filters'))
                this.localTable.filters = params.filters ? {...params.filters} : null
            if (Object.hasOwn(params, 'search'))
                this.localTable.search = params.search

            this.isHttp
                ?   http.get(this.url, {
                        requestId: this.id,
                        params: {
                            ...params,
                            filters: this.localTable.filters ? {...this.localTable.filters} : null,
                            search: this.localTable.search,
                        },
                    })
                    .then(function(response){
                        this.localTable.data = [...response.data.data]
                        this.localTable.meta = {...response.data.meta}
                        this.localTable.links = {...response.data.links}

                        onResponse(response)
                    }.bind(this))
                :   router.get(this.url, {
                        ...params,
                        filters: this.localTable.filters ? {...this.localTable.filters} : null,
                        search: this.localTable.search,
                    },
                    {
                        preserveState: preserveState
                    })
        }
    },

    computed: {
        visibleColumns() {
            return this.columns.filter(column => column.isVisible !== false)
        },
        // Исключаем колонки в которые rowLinks isVisible = false
        // Если функция, вычисляем её в RowLink.vue
        visibleRowLinks() {
            return this.rowLinks.filter(link => {
                if (typeof link.isVisible === 'function')
                    return this.localTable.data.some(row => link.isVisible(row));

                if(typeof link.isVisible === 'boolean')
                    return link.isVisible !== false;
            });
        },
        tableHeadValues() {
            let headValues = []

            this.visibleColumns.forEach(col => {
                headValues.push({
                    hasFilter:  (col.filterName || col.dataIndex) && this.localTable.meta.filters?.[(col.filterName ?? col.dataIndex)],
                    hasSort:    col.hasSort ? true : false,
                    sortName:   col.hasSort ? col.sortName ?? col.dataIndex : null,
                    title:      col.title ?? '',
                })
            })

            this.visibleRowLinks.forEach(col => {
                headValues.push({ title: '' })
            })

            if (this.hasEditButton)
                headValues.push({ title: '' })
            if (this.hasShowButton)
                headValues.push({ title: '' })
            if (this.hasDeleteButton)
                headValues.push({ title: '' })

            return headValues
        },

        isHttp() {
            return this.data === null
        }
    },

    watch: {
        data: {
            deep: true,
            handler(val) {
                this.localTable.data = [...val]
            },
        },
        meta: {
            deep: true,
            handler(val) {
                this.localTable.meta = {...val}
            },
        },
        links: {
            deep: true,
            handler(val) {
                this.localTable.links = {...val}
            },
        },
    },

    created() {
        // Берём данные из запроса при props.data === null
        // Иначе берём из пропсов
        if (this.isHttp) {
            http
                .get(this.url)
                .then(function(response){
                    this.localTable.data  = [...response.data.data]
                    this.localTable.meta  = {...response.data.meta}
                    this.localTable.links = {...response.data.links}
                }.bind(this))
        }
        else {
            this.localTable.data  = [...this.data]
            this.localTable.meta  = {...this.meta}
            this.localTable.links = {...this.links}
        }
    },

    mounted() {
        this.subscribeChannels();
    },
    beforeUnmount() {
        this.unsubscribeChannels();
    },
}
</script>

<template>
    <BaseTable v-bind="$attrs" class="resource-table">
        <!-- HEADER -->
        <template #toolbar-left>
            <slot name="toolbar-left" />
            <ResourceTableToolbarLeft
                :id
                :url
                :has-search-input
                :on-search-input
            />
        </template>

        <template v-if="localTable.meta.last_page > 1" #paginator-top>
            <TablePaginator v-bind="localTable.meta" :id />
        </template>

        <template #toolbar-right>
            <slot name="toolbar-right" />
            <ResourceTableToolbarRight
                :has-create-button
                :actions
                :on-create="onCreateButtonClick"
            />
        </template>

        <template v-if="filters.length > 0" #filters>
            <ResourceTableFilters
                :id
                :filters
                :filters-values="localTable.meta.filters"
                :url
            />
        </template>

        <!-- CONTENT -->
        <template #colgroup>
            <col v-for="column in visibleColumns"  :width="column.width ?? 'auto'"/>

            <col v-if="hasDeleteButton  && localTable.data.length > 0" width="60px" />
            <col v-if="hasShowButton    && localTable.data.length > 0" width="60px" />
            <col v-if="hasEditButton    && localTable.data.length > 0" width="60px" />

            <col v-for="link in visibleRowLinks"   :width="link.width ?? '60px'"/>
        </template>

        <template v-if="localTable.data.length > 0" #thead>
            <ResourceTableHead
                :id
                :table-head-values
                :sort="localTable.meta.sort"
                :url
            />
        </template>

        <template #tbody>
            <LoadingOverlay :is-full-size="false" :position="{
                top: '5rem'
            }" :request-id="id"/>
            <ResourceTableBody
                :id
                :url
                :data="localTable.data"
                :columns="visibleColumns"
                :row-links="visibleRowLinks"
                :row-classes
                :has-show-button
                :has-edit-button
                :has-delete-button
                :has-delete-warning-popup
                :show-button-ico
                :edit-button-ico
                :delete-button-ico
                :on-show="onShowButtonClick"
                :on-edit="onEditButtonClick"
                :on-delete="onDeleteButtonClick"
                :on-row-click
            />
        </template>

        <!-- FOOTER -->
        <template v-if="localTable.meta.last_page > 1" #paginator-bottom>
            <TablePaginator v-bind="localTable.meta" :id />
        </template>
    </BaseTable>
</template>

<style lang="sass" scoped>
.resource-table
    :deep()
        .table-header
            padding: 0 15px

        .table-content
            .not-data-cell .table-cell-container
                height: 250px
                padding: 35px 0px

                display: flex
                flex-direction: column
                gap: 25px

                font-size: 1.2rem

            .table-file-status-cell .table-cell-container
                padding: 5px
</style>
