<script>
import TablePaginatorLink   from './TablePaginatorLink.vue'
import Input                from '../../../../input/Input.vue';

export default {
    inheritAttrs: false,

    inject: {
        onPaginate: {
            type: Function,
            default: null
        }
    },

    components: {
        TablePaginatorLink,
        Input
    },

    props: {
        id: {
            type: String,
            default: () => `resource-table:${window.location.href}`
        },
        url: {
            type: String,
            default: () => window.location.href
        },
        current_page: {
            type: Number,
            default: 1,
            validator(value) {
                if (value < 1) return false

                return true
            }
        },
        last_page: {
            type: Number,
            default: 1,
            validator(value) {
                if (value < 1) return false

                return true
            }
        },
        position: {
            type: String,
            default: "center-center",
            validator(val) {
                return [
                    "top-left",
                    "top-center",
                    "top-right",

                    "center-left",
                    "center-center",
                    "center-right",

                    "bottom-left",
                    "bottom-center",
                    "bottom-right",
                ].includes(val);
            },
        },
    },

    data() {
        return {
            searchInputTimer: null,
            inputText: ''
        }
    },

    methods:{
        inputHandler(event) {
            const page = event?.target?.value ?? '';
            this.inputText = page

            clearTimeout(this.searchInputTimer);

            this.searchInputTimer = setTimeout(
                this.onPaginate !== null
                ? () => this.onPaginate(page)
                : () => {
                    if (page.trim() === '') return;

                    let pageNumber = Number(page)
                    if (page > this.last_page) {
                        pageNumber = this.last_page
                        this.inputText = this.last_page
                    }
                    else if (page < 1) {
                        pageNumber = 1
                        this.inputText = 1
                    }

                    http.get(this.url, {
                        requestId: this.id,
                        params: {
                            page: pageNumber
                        }
                    })
                }, 1000
            );
        },
    },

    watch: {
        current_page: {
            immediate: true,
            handler(val) {
                this.inputText = val
            }
        }
    }
}
</script>

<template>
    <div class="paginate-container">
        <ul :class="['paginate-list-container', position]">
            <TablePaginatorLink v-if="current_page > 3" :page="1" icoType="chevron-left"                        :url :id />
            <TablePaginatorLink v-if="current_page > 2" :page="current_page - 2"                                :url :id />
            <TablePaginatorLink v-if="current_page > 1" :page="current_page - 1"                                :url :id />

            <Input
                type="number"
                class="string-input"
                :style="{
                    width: `${String(inputText).length + 3}ch`
                }"
                placeholder="..."
                name="search[page]"
                :value="inputText"
                :on-input="inputHandler"
            />

            <TablePaginatorLink v-if="current_page < last_page"     :page="current_page + 1"                    :url :id />
            <TablePaginatorLink v-if="current_page < last_page - 1" :page="current_page + 2"                    :url :id />
            <TablePaginatorLink v-if="current_page < last_page - 2" :page="last_page" icoType="chevron-right"   :url :id />
        </ul>
    </div>
</template>

<style lang="sass" scoped>
.paginate-container .paginate-list-container
    display: flex
    gap: 5px

    &.top-left
        justify-content: flex-start
        align-items: center
    &.top-center
        justify-content: center
        align-items: center
    &.top-right
        justify-content: flex-end
        align-items: center
    &.center-left
        justify-content: flex-start
        align-items: center
    &.center-center
        justify-content: center
        align-items: center
    &.center-right
        justify-content: flex-end
        align-items: center
    &.bottom-left
        justify-content: flex-start
        align-items: center
    &.bottom-center
        justify-content: center
        align-items: center
    &.bottom-right
        justify-content: flex-end
        align-items: center
</style>
