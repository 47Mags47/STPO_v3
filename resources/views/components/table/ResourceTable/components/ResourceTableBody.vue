<script>
import { h } from 'vue';
import TableRow from '../../components/TableRow.vue';
import TableTd from '../../components/TableTd.vue';
import RowLink from '../RowLink.vue';
import Button from '../../../button/Button.vue';
import Ico from '../../../other/Ico.vue';
import DeletePopupWarning from './DeletePopupWarning.vue';

export default {
    components: {
        RowLink,
        TableRow,
        TableTd,
        Button,
        Ico,
        DeletePopupWarning,
    },
    props: {
        // DEFAULT
        id: {
            type: String,
            default: `resource-table:${window.location.pathname}`
        },
        data: {
            type: Array,
            default: () => []
        },
        columns: {
            type: Array,
            default: () => []
        },
        rowLinks: {
            type: Array,
            default: () => [],
        },
        rowClasses: {
            type: [Array, String, Function, Object],
            default: null
        },
        url: {
            type: String,
            default: () => window.location.href
        },

        // ICO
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

        // HAS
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
            default: false,
        },

        // HANDLERS
        onShow: {
            type: Function,
            default: () => {}
        },
        onDelete: {
            type: Function,
            default: () => {}
        },
        onEdit: {
            type: Function,
            default: () => {}
        },
        onRowClick: {
            type: Function,
            default: null
        },
    },

    data() {
        return {
            deleteWarningRow: {},
        }
    },

    methods: {
        // CHECKS
        checkCellVisible(row, column) {
            let visible = column.visible ?? true

            return typeof visible === 'function'
                ? visible(row)
                : visible ?? true
        },
        checkRowHasShowButton(row) {
            return typeof this.hasShowButton === 'function'
                ? this.hasShowButton(row)
                : this.hasShowButton
        },
        checkRowHasEditButton(row) {
            return typeof this.hasEditButton === 'function'
                ? this.hasEditButton(row)
                : this.hasEditButton
        },
        checkRowHasDeleteButton(row) {
            return typeof this.hasDeleteButton === 'function'
                ? this.hasDeleteButton(row)
                : this.hasDeleteButton
        },
        checkHasDeleteWarningPopup(row) {
            return typeof this.hasDeleteWarningPopup === 'function'
                ? this.hasDeleteWarningPopup(row)
                : this.hasDeleteWarningPopup
        },

        // GETTERS
        getCellRowspan(row, column, index) {
            if (typeof column.rowspan === 'function') {
                return column.rowspan(row, index, this.data)
            }

            return column.rowspan
        },
        getCellValue(row, column){
            if('render' in column) {
                let renderData = column.render(row)

                let props = {
                    ...renderData.props,
                    onClick: (e) => renderData.props.onClick ? renderData.props.onClick(e) : null
                }

                return () => h(renderData.component ?? 'div', {...props});
            }

            if(typeof column.value == 'function')
                return column.value(row)

            return Object.get(row, column.dataIndex)
        },
        getRowClasses(row) {
            if (this.rowClasses === null)
                return

            if (typeof this.rowClasses === 'string')
                return this.rowClasses

            if (typeof this.rowClasses === 'object')
                return Object.keys().filter((key) => this.rowClasses[key] === true).join(' ')

            if (Array.isArray(this.rowClasses))
                return this.rowClasses.join(' ')

            if (typeof this.rowClasses === 'function') {
                let returned = this.rowClasses(row)

                if ( typeof returned !== 'string' )
                    console.error('rowClasses должен возвращать строку. Возвращаемое значение: ', returned)

                return returned
            }
        },
        getDeleteWarningUrl(row) {
            return new URL(location.href).origin + new URL(location.href).pathname + '/' + row.id
        },

        // HANDLERS
        deleteClickHandler(row, confirmed=false) {
            if (this.checkHasDeleteWarningPopup(row) && !confirmed)
                http.delete(this.getDeleteWarningUrl(row), {
                    data: {
                        id: row.id,
                        confirmed: false,
                    }
                })
                .then((response) => {
                    this.deleteWarningRow = {
                        id: row.id,
                        ...response.data
                    };
                })

            else
                this.onDelete(row, {
                    id: row.id,
                    confirmed: true
                });
        },

        closeDeletePopupHandler(row) {
            if (this.deleteWarningRow.id === row.id)
                this.deleteWarningRow = {}
        }
    },
};
</script>

<template>
    <template v-if="data.length > 0">
        <TableRow
            v-for="(row, index) in data"
            :key="row.id ?? index"
            :class="getRowClasses(row)"
            @click="(e) => onRowClick ? onRowClick(e, row) : null"
        >
            <template v-for="column in columns" :key="column.dataIndex">
                <TableTd
                    v-if="
                        checkCellVisible(row, column)
                        && getCellRowspan(row, column, index) !== 0
                    "
                    v-bind="{
                        ...column,
                        row,
                        value: getCellValue(row, column),
                        rowspan: getCellRowspan(row, column, index)
                    }"
                />
            </template>

            <TableTd v-if="checkRowHasDeleteButton(row)">
                <Button type="red" @click.stop="() => deleteClickHandler(row)">
                    <Ico :type="typeof deleteButtonIco === 'function' ? deleteButtonIco(row) : deleteButtonIco" />
                </Button>
                <Transition name="popup">
                    <DeletePopupWarning
                        v-if="checkHasDeleteWarningPopup(row) && deleteWarningRow.id === row.id"
                        :row="deleteWarningRow"
                        :on-close="closeDeletePopupHandler"
                        :on-delete="deleteClickHandler"
                    />
                </Transition>
            </TableTd>

            <TableTd v-if="checkRowHasShowButton(row)">
                <Button type="main" @click="() => onShow(row)">
                    <Ico :type="typeof showButtonIco === 'function' ? showButtonIco(row) : showButtonIco" />
                </Button>
            </TableTd>

            <TableTd v-if="checkRowHasEditButton(row)">
                <Button type="main" @click="() => onEdit(row)">
                    <Ico :type="typeof editButtonIco === 'function' ? editButtonIco(row) : editButtonIco" />
                </Button>
            </TableTd>

            <RowLink
                v-for="link in rowLinks"
                :key="link.name ?? link"
                v-bind="{ ...link, row }"
            />
        </TableRow>
    </template>

    <tr v-else>
        <TableTd
            :colspan="columns.length + rowLinks.length"
            vertical="center"
            horizontal="center"
            class="not-data-cell"
        >
            <Ico
                class="h-[148px]!"
                type="database"
            />

            <span class="text">Данных нет :(</span>
        </TableTd>
    </tr>
</template>

<style lang="sass" scoped>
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
