<script>
import { useResourceTableStore }    from '@storage';
import Input        from '../../../../input/Input.vue';

export default {
    components: {
        Input
    },
    props: {
        id: {
            type: String,
            default: null
        },
        url: {
            type: String,
            default: () => window.location.href
        },

        // HANDLERS
        hasSearchInput: {
            type: Boolean,
            default: true
        },
        onSearchInput: {
            type: Function,
            default: () => {}
        }
    },

    data() {
        return {
            searchInputTimer: null,
            resourceTableStore: useResourceTableStore(),
        }
    },

    methods: {
        searchInputHandler(e) {
            clearTimeout(this.searchInputTimer);

            this.searchInputTimer = setTimeout(
                this.onSearchInput !== null
                    ? () => {
                        this.onSearchInput(e)
                    }
                    : () => {
                        http.get(this.url,
                        {
                            requestId: this.id,
                            params: {
                                search: e.target.value,
                                filters: {
                                    ...this.resourceTableStore.getFilters(this.id)
                                    // HACK sort
                                }
                            }
                        }).then(function(response){
                            this.resourceTableStore.setData(this.id, response.data.data)
                            this.resourceTableStore.setMeta(this.id, response.data.meta)
                            this.resourceTableStore.setLinks(this.id, response.data.links)
                        }.bind(this))
                    }, 1000
                )
        },
    },

    unmounted() {
        clearTimeout(this.searchInputTimer);
    }
};
</script>

<template>
    <div class="toolbar-left-wrapper">
        <slot name="toolbar-left" />
        <Input
            type="search"
            v-if="hasSearchInput"
            :form="id"
            class="string-input"
            placeholder="Поиск.."
            name="search"
            :on-input="searchInputHandler"
        />
    </div>
</template>

<style lang="sass" scoped>
.toolbar-left-wrapper
    width: 100%
    height: 100%

    :deep(input)
        width: 240px
</style>
