<script>
import { router, usePage } from '@inertiajs/vue3';
import ResourceTable from '../ResourceTable/ResourceTable.vue';
import Ico from '../../Ico.vue';

export default {
    components: {
        ResourceTable
    },
    props: {
        columns: {
            type: Array,
            default: () => []
        },
        fileChannel: {
            type: String,
            default: null
        },
        rowLinks: {
            type: Array,
            default: () => []
        },
        hasErrorCollumn: {
            type: Boolean,
            default: true
        },
        propName: {
            type: String,
            default: 'files'
        }
    },
    computed: {
        files() {
            return usePage().props[this.propName]
        },
        newColumns() {
            return [
                {
                    title: '',
                    type: 'render',
                    width: '25px',
                    position: 'center-center',
                    class: 'table-file-status-cell',
                    render: (row) => {
                        return {
                            component: Ico,
                            props: {
                                type: 'circle',
                                title: this.getFileTitle(row.file),
                                style: `color: ${this.getStatusColor(row.file)}`,
                                fill: true
                            }
                        }
                    },
                }
            ].concat(this.columns)
        },
        newRowLinks(){
            let links = this.rowLinks

            if(this.hasErrorCollumn)
                links.push({
                    isVisible: (file) => file.file.errors > 0,
                    ico: 'bug',
                    color: 'red',
                    onClick: (file) => router.get(route('files.errors', {file: file.file.id}))
                })

            return links
        }
    },

    methods: {
        getStatusColor(file) {
            if (file.errors > 0)
                return 'red'

            return {
                'ok': 'green',
                'creating': 'orange',
                'reading': 'orange',
                'moving': 'orange',
                'error': 'red'
            }[file.status.code] ?? 'black'
        },

        getFileTitle(file) {
            return file.status.name
        }
    },

    mounted() {
        if (this.fileChannel !== null){
            console.log(this.fileChannel)
            // HACK додумать логику, что бы при быстрой смене статуса флажок не мигал
            Echo.private(this.fileChannel)
                .listen('.update', (data) => {
                    if(this.files === undefined)
                        return

                    let index = this.files.data.findIndex((file) => file.id === data.file.id)

                    if (index >= 0)
                        this.files.data[index] = data.file
                })
        }
    },

    beforeUnmount() {
        if (this.fileChannel !== null) {
            Echo.leave(this.fileChannel)
        }
    }
}
</script>

<template>
    <ResourceTable
        :data="files.data"
        :meta="files.meta"
        :columns="newColumns"
        :rowLinks="newRowLinks"
    />
</template>
