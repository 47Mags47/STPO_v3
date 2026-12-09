<script>
import { usePage } from "@inertiajs/vue3";
import { ResourceTable } from "@components";

export default {
    components: {
        ResourceTable,
    },
    computed: {
        themes: () => usePage().props.themes,
        sortedThemes() {
            return {
                ...this.themes,
                data: [...this.themes.data].sort((a, b) => a.group.name.localeCompare(b.group.name, 'ru')),
            };
        },
    }
};
</script>

<template>
    <ResourceTable
        caption="Темы обращений"

        :has-create-button="true"
        :has-delete-button="true"
        :has-edit-button="true"
        :has-search-input="true"

        :data="sortedThemes.data"
        :meta="sortedThemes.meta"
        :columns="[
            {
                title: 'Группа',
                width: '200px',
                dataIndex: 'group.name',
                rowspan: (row, index, data) => {
                    const groupName = row.group.name;

                    if (index > 0 && data[index - 1].group.name === groupName) {
                        return 0;
                    }

                    let count = 1;

                    for (let i = index + 1; i < data.length; i++) {
                        if (data[i].group.name !== groupName) break;
                        count++;
                    }

                    return count;
                },
            },
            {
                title: 'Наименование',
                dataIndex: 'name',
            },
            {
                type: 'bool',
                title: 'По умолчанию',
                dataIndex: 'is_default',
                width: '150px',
            }
        ]"
    />
</template>
