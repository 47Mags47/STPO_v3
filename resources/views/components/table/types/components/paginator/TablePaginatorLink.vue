<script>
import { useResourceTableStore }    from '@storage';
import { Link }                     from '@inertiajs/vue3';
import Ico                          from '../../../../other/Ico.vue';
import Button                       from '../../../../button/Button.vue';

export default {
    inject: {
        onPaginate: {
            type: Function,
            default: null
        }
    },

    components: {
        Link,
        Button,
        Ico
    },

    props: {
        id: {
            type: String,
            default: () => `resource-table:${window.location.href}`
        },
        url: {
            type: String,
            default: () => typeof location !== 'undefined' ? location.href : ''
        },
        icoType: {
            type: String,
            default: null
        },
        page: {
            type: Number,
            default: null
        },
        active: {
            type: Boolean,
            default: false,
        },
    },

    data() {
        return {
            resourceTableStore: useResourceTableStore(),
        }
    },

    methods: {
        linkClickHandler(){
            if (this.onPaginate === null) {
                http.get(this.url, {
                    requestId: this.id,
                    params: {
                        page: this.page,
                        filters: {
                            ...this.resourceTableStore.getFilters(this.id)
                        }
                    }
                }).then(function(response){
                    this.resourceTableStore.setData(this.id, response.data.data)
                    this.resourceTableStore.setMeta(this.id, response.data.meta)
                    this.resourceTableStore.setLinks(this.id, response.data.links)
                }.bind(this))
            }
            else
                this.onPaginate(this.page)

            // this.resourceTableStore.setPage(this.id, this.page)
        }
    }
}
</script>

<template>
    <li class="paginate-link-container">
        <Button type="main" class="ico-button" :active @click="linkClickHandler">
            <Ico v-if="icoType !== null" :type="icoType" />
            <span v-else>{{ page }}</span>
        </Button>
    </li>
</template>

<style lang="sass" scoped>
.paginate-link-container
    width: 35px
    height: 35px
</style>
