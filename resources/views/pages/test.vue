<script>
import { ResourceForm } from '@components'
import Input from '../components/inputs/input/Input.vue';
import Filter from '../components/inputs/filter/Filter.vue';

export default {
    components: {
        ResourceForm,
        Input
    }
}
</script>

<template>
    <ResourceForm
        :inputs="[
            {
                type: 'singleSelectPopup',
                data: [],
                filters: [
                    {
                        type: 'multiSelectPopup',
                        label: 'Отправитель',
                        name: 'sender_id',
                        labelKey: 'full_name',
                        caption: 'Отправители',
                        placeholder: 'Отправитель: выбрано -',
                        url: route('appeal.senders.index'),
                        hasSearchInput: false,
                        columns: [
                            {
                                title: 'Фамилия',
                                dataIndex: 'last_name',
                            },
                            {
                                title: 'Имя',
                                dataIndex: 'first_name',
                            },
                            {
                                title: 'Отчество',
                                dataIndex: 'middle_name',
                            }
                        ]
                    },
                ]
            }
        ]"
    />
</template>
