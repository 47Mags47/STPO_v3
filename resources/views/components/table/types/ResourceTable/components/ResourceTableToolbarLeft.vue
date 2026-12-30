<script>
import Input        from '../../../../input/Input.vue';

export default {
    inject: ['query'],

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
        }
    },

    methods: {
        searchInputHandler(e) {
            clearTimeout(this.searchInputTimer);

            if (['мяу', 'метеор', 'инфекция'].includes(e.target.value))
                return

            this.searchInputTimer = setTimeout(
                this.onSearchInput !== null
                    ? () => {
                        this.onSearchInput(e)
                    }
                    : () => {
                        this.query({
                            search: e.target.value,
                            page: 1,
                        })
                    }, 1000)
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
