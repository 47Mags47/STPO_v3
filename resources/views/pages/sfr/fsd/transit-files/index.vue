<script>
import { router, usePage }  from "@inertiajs/vue3";
import { Table }            from "@components";

export default {
    components: {
        Table,
    },
    computed: {
        files: () => usePage().props.files,
    },
    data(){
        return {
            router,
        }
    }
};
</script>

<template>
    <Table
        type="file"
        header="Федеральная социальная доплата (Файлы проезда)"
        fileChannel="sfr.fsd.transit-files"
        :hasCreateButton="true"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'file.name',
            },
            {
                title: 'Загружен',
                type: 'datetime',
                dataIndex: 'created_at',
                width: '150px'
            },
        ]"
    />
</template>
