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
        type="main"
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
                dataIndex: 'permission.division.name',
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
                valueKey: 'code',
                labelKey: 'name'
            }
        ]"
    />
</template>
