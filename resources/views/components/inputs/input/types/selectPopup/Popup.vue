<script>
import { http } from '@/helpers/http';
import Ico from '../../../../Ico.vue';
import ResourceTable from '../../../../tables/ResourceTable/ResourceTable.vue';
import Input from '../../Input.vue';
import RedButton from '../../../../buttons/RedButton.vue';
import BlueButton from '../../../../buttons/BlueButton.vue';
import LoadingOverlay from '../../../../LoadingOverlay.vue';

export default {
    provide() {
        return {
            onPaginate: (...args) => this.paginateClickHandler(...args),
        }
    },

    components: {
        Input,
        ResourceTable,
        Ico,
        RedButton,
        BlueButton,
        LoadingOverlay,
    },

    props: {
        // INPUT
        name: {
            type: String,
            default: null
        },
        valueKey: {
            type: String,
            default: "id"
        },
        value: {
            type: [Number, String, Array],
            default: null
        },

        // HANDLERS
        onClose: {
            type: Function,
            default: () => {}
        },
        onSelect: {
            type: Function,
            default: () => {}
        },
        onChange: {
            type: Function,
            default: () => {}
        },

        // OTHER
        ico: {
            type: [String, Function],
            default: 'book-text'
        },
        url: {
            type: String,
            default: () => typeof location !== 'undefined' ? location.href : ''
        },
        urlParams: {
            type: Object,
            default: {}
        }
    },

    data() {
        return {
            data: [],
            meta: {},
            links: {},
        }
    },

    computed: {
        isArray() {
            return Array.isArray(this.value)
        },

        columns() {
            const columns = [...(this.$attrs.columns ?? [])]

            // Добавляем во все колонки обязательную колонку выбора
            columns.push(
                {
                    type: 'render',
                    width: '40px',
                    position: 'center-center',
                    render: (row) => {
                        const value = Object.get(row, this.valueKey)

                        return {
                            component: Input,
                            props: {
                                type: this.isArray ? 'checkbox' : 'radio',
                                name: `${this.name}[]`,
                                value: value,
                                checked: this.isArray
                                    ? this.value.includes(value)
                                    : this.value === value,
                                onChange: (e, v) => this.onChange(e, row),
                            }
                        };
                    }
                }
            )

            return columns
        },
    },

    methods: {
        httpQuery(params = {}) {
            http
                .get(this.url, {
                    params: {
                        ...this.urlParams,
                        ...params
                    },
                    requestId: this.name
                })
                .then(function(response){
                    this.data = response.data.data
                    this.meta = response.data.meta
                    this.links = response.data.links
                }.bind(this))
        },

        searchInputHandler(e) {
            const page = e.target?.value

            this.httpQuery({ page: page })
        },
        paginateClickHandler(page) {
            this.httpQuery({ page: page })
        },
        rowClickHandler(e, row) {
            // Если клик по инпуту
            // Пропускаем (чтобы не запускался этот обработчик) одновременно с обработчиками чекбокса или радио
            if (e.target.closest('input')) {
                return
            }

            this.onChange(e, row)
        }
    },

    created() {
        this.httpQuery()
    }
}
</script>

<template>
    <div class="select-popup-content size-full overflow-y-auto">
        <LoadingOverlay :request-id="name"/>
        <ResourceTable
            v-bind="$attrs"
            :id="`popup-table-${name}`"
            :has-create-button="false"
            :has-delete-button="false"
            :has-edit-button="false"
            :on-search-input="searchInputHandler"
            :on-row-click="rowClickHandler"
            :row-classes="'cursor-pointer'"
            :columns
            :data
            :meta
            :links
        />
    </div>
</template>

<style lang="sass" scoped>
:deep(table tr td)
    border-right: var(--table-border)

.select-popup-content
    display: flex
    flex-direction: column
    gap: 5px

    padding: 6px 15px
    background-color: var(--background-color)

    @include scroll()
</style>
