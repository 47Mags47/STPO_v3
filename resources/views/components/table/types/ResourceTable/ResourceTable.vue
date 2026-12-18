<script>
import { defineAsyncComponent }     from 'vue';
import { router }                   from '@inertiajs/vue3';
import { useResourceTableStore }    from '@storage';
import BaseTable                    from '../../BaseTable.vue';
import ResourceTableToolbarLeft     from './components/ResourceTableToolbarLeft.vue';
import ResourceTableToolbarRight    from './components/ResourceTableToolbarRight.vue';
import ResourceTableFilters         from './components/ResourceTableFilters.vue';
import ResourceTableBody            from './components/ResourceTableBody.vue';
import ResourceTableHead            from './components/ResourceTableHead.vue';
import LoadingOverlay               from '../../../other/LoadingOverlay.vue';

export default {
    inheritAttrs: false,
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
            default: () => `resource-table:${window.location.href}`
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
            resourceTableStore: useResourceTableStore(),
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
    },

    computed: {
        visibleColumns() {
            return this.columns.filter(column => column.isVisible !== false);
        },
        // Исключаем колонки в которые rowLinks isVisible = false
        // Если функция, вычисляем её в RowLink.vue
        visibleRowLinks() {
            return this.rowLinks.filter(link => link.isVisible !== false);
        },
        tableHeadValues() {
            let headValues = []

            const filters = this.resourceTableStore.getFilters(this.id)

            this.visibleColumns.forEach(col => {
                headValues.push({
                    hasFilter:  col.filterName && filters[col.filterName] ? true : false,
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

        table() {
            return  {
                data:  this.resourceTableStore.getData(this.id),
                meta:  this.resourceTableStore.getMeta(this.id),
                links: this.resourceTableStore.getLinks(this.id),
            }
        }
    },

    watch: {
        // Если data !== null, используем этот watch (следим за пропсом data компонента)
        data: {
            handler(val) {
                if (val === null)
                    return

                // console.log(3, val, this.meta)

                this.resourceTableStore.setData(this.id,  val)
                this.resourceTableStore.setMeta(this.id,  this.meta)
                this.resourceTableStore.setLinks(this.id, this.links)
            },
            deep: true
        },

        // Если data === null, используем этот watch (следим за пропсами inertia)
        '$page.props': {
            async handler() {
                if (this.data !== null)
                    return

                const response = await http.get(this.url);

                this.resourceTableStore.setData(this.id, response.data.data);
                this.resourceTableStore.setMeta(this.id, response.data.meta);
                this.resourceTableStore.setLinks(this.id, response.data.links);
            },
        },
    },

    created() {
        this.resourceTableStore.create(this.id)

        const hasFiltersInStorage = Object.keys(this.resourceTableStore.getFilters(this.id)).length > 0

        if (hasFiltersInStorage)
            return

        // Если фильтров в хранилище нет,
        // Берём данные из запроса при props.data === null
        // Иначе берём из пропсов
        if (this.data === null) {
            http
                .get(this.url)
                .then(function(response){
                    this.resourceTableStore.setData(this.id, response.data.data)
                    this.resourceTableStore.setMeta(this.id, response.data.meta)
                    this.resourceTableStore.setLinks(this.id, response.data.links)
                }.bind(this))
        }
        else {
            this.resourceTableStore.setData(this.id,  this.data)
            this.resourceTableStore.setMeta(this.id,  this.meta)
            this.resourceTableStore.setLinks(this.id, this.links)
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

        <template v-if="table.meta.last_page > 1" #paginator-top>
            <TablePaginator v-bind="table.meta" :id />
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
                :url
            />
        </template>

        <!-- CONTENT -->
        <template #colgroup>
            <col v-for="column in visibleColumns"  :width="column.width ?? 'auto'"/>

            <col v-if="hasDeleteButton  && table.data.length > 0" width="60px" />
            <col v-if="hasShowButton    && table.data.length > 0" width="60px" />
            <col v-if="hasEditButton    && table.data.length > 0" width="60px" />

            <col v-for="link in visibleRowLinks"   :width="link.width ?? '60px'"/>
        </template>

        <template v-if="table.data.length > 0" #thead>
            <ResourceTableHead
                :id
                :table-head-values
            />
        </template>

        <template #tbody>
            <LoadingOverlay :is-full-size="false" :position="{
                top: '5rem'
            }" :request-id="id"/>
            <ResourceTableBody
                :id
                :url
                :data="table.data"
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
        <template v-if="table.meta.last_page > 1" #paginator-bottom>
            <TablePaginator v-bind="table.meta" :id />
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
