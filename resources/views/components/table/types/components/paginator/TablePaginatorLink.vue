<script>
import { Link, router } from '@inertiajs/vue3';
import Ico              from '../../../../other/Ico.vue';
import Button           from '../../../../button/Button.vue';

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

    methods: {
        linkClickHandler(){
            if (this.onPaginate === null)
                router.get(this.url, {}, { preserveState: true, replace: true })
            else
                this.onPaginate(this.page)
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
