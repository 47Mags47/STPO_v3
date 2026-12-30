<script>
import { router }   from "@inertiajs/vue3";
import { Table }    from "@components";

export default {
    components: {
        Table,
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
        header="Федеральная социальная доплата (Запросы СФР)"
        fileChannel="sfr.fsd.sfr-files"
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :rowLinks="[
            {
                ico: 'file',
                onClick: (file) => router.visit(route('sfr.fsd.result-files.index', { 'SFRFile': file.id })),
            }
        ]"
        :columns="[
            {
                title: 'Наименование',
                dataIndex: 'file.name',
            },
            {
                type: 'date',
                title: 'Дата начала',
                dataIndex: 'date_start',
                width: '100px'
            },
            {
                type: 'date',
                title: 'Дата окончания',
                dataIndex: 'date_end',
                width: '100px'
            },
        ]"
    />
</template>
