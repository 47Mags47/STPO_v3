<script>
import { usePage }  from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        templates: () => usePage().props.templates,
    },
    methods: {
        downloadButtonClickHandler(template)
        {
            window.location.href = route('files.download', {file: template.file.id})
        }
    }
};
</script>

<template>
    <Table
        type="main"
        header="Шаблоны"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasDeleteButton="true"
        :data="templates.data"
        :meta="templates.meta"
        :columns="[
            {
                title: 'Класс',
                dataIndex: 'writer',
                width: '250px'
            },
            {
                title: 'Описание',
                dataIndex: 'description',
            },
            {
                title: 'Файл',
                dataIndex: 'file.name',
                width: '250px'
            },
        ]"
        :rowLinks="[
            {
                ico: 'download',
                onClick: downloadButtonClickHandler
            }
        ]"
    />
</template>
