<script>
import { router, usePage }  from '@inertiajs/vue3';
import { Table }            from '@components'


export default {
    components: {
        Table
    },

    computed: {
        user_permissions: () => usePage().props.user_permissions,
        permissions: () => usePage().props.permissions.data,
    }
}
</script>

<template>
    <Table
        header='Доступ к модулю "Ветеран труда"'
        :hasCreateButton="true"
        :hasDeleteButton="true"
        :data="user_permissions.data"
        :meta="user_permissions.meta"
        :columns="[
            {
                title: 'Имя',
                dataIndex: 'user.first_name',
                width: '300px',
                hasSort: true,
            },
            {
                title: 'Фамилия',
                dataIndex: 'user.last_name',
                width: '300px',
                hasSort: true,
            },
            {
                title: 'Отчество',
                dataIndex: 'user.middle_name',
                width: '300px',
                hasSort: true,
            },
            {
                title: 'Организация',
                dataIndex: 'division.name',
                hasSort: true,
                sortName: 'division.name'
            },
            {
                title: 'Доступ',
                dataIndex: 'permission.name',
                width: '350px',
                hasSort: true,
            },
        ]"
        :filters="[
            {
                type: 'singleSelectFilter',
                name: 'permission.code',
                options: permissions,
                label:    'Доступ',
                valueKey: 'code',
                labelKey: 'name'
            },
            {
                type: 'multiSelectPopupFilter',
                label: 'Сотрудник: выбрано -',
                name: 'user_id',
                labelKey: 'full_name',
                header: 'Сотрудники',
                url: route('appeal.senders.index'),
                hasSearchInput: true,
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
                    },
                ],
            },
        ]"
    />
</template>
