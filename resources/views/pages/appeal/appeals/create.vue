<script>
import { ResourceForm } from "@components";

export default{
    components: {
        ResourceForm
    },
}
</script>

<template>
    <ResourceForm
    header="Новая запись (обращение)"
    :action="route('appeal.appeals.store')"
    :inputs="[
        {
            type: 'singleSelectPopup',
            name: 'theme_id',
            label: 'Тема',
            caption: 'Темы',
            hasSearchInput: true,
            url: route('appeal.themes.index'),
            columns: [
                {
                    title: 'Раздел',
                    dataIndex: 'group.name',
                    width: '180px',
                    name: 'group',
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
                    title: 'Название',
                    dataIndex: 'name',
                },
            ],
        },
        {
            type: 'text',
            name: 'comment',
            label: 'Комментарий'
        },
    ]"/>
</template>
