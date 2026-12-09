<script>
import { router, usePage } from "@inertiajs/vue3";
import { ResourceTable, BlueButton, RedButton } from "@components";
import { shallowRef } from "vue";

export default {
    components: {
        ResourceTable,
    },
    computed: {
        appeals:            () => usePage().props.appeals,
        current_user:       () => usePage().props.current_user.data,

        themes:             () => usePage().props.themes.data,
        statuses:           () => usePage().props.statuses.data,
    },
    data(){
        return {
            BlueButton: shallowRef(BlueButton),
            RedButton: shallowRef(RedButton),
            appealList: [...usePage().props.appeals.data],
            router, hasPermission,
        }
    },

    methods: {
        getAppealActions(row) {
            const status   = row.status.code;

            const isSender = this.current_user.id === row.sender.id;
            const isWorker = this.current_user.id === row.worker?.id;
            const canWork  = hasPermission('appeal_work');

            const canAccept   = status === 'new' && canWork && !isSender
            const canGo       = isSender || isWorker
            const canClose    = (status === 'new' || status === 'in_work' || status === 'reaccepted') && (isSender || isWorker)
            const canReaccept = status === 'closed' && (isSender || isWorker)

            return {
                first: {
                    component: (canAccept || canGo) ? this.BlueButton : null,
                    text: canAccept ? 'Принять' : canGo ? 'Перейти' : null,
                    onClick: () => {
                        if (canAccept)
                            router.post(route('appeal.accept', { appeal: row.id }))
                        else if (canGo)
                            router.get(route('appeal.appeals.show', { appeal: row.id }))
                    }
                },
                second: {
                    component: canClose ? this.RedButton : canReaccept ? this.BlueButton : null,
                    text: canClose ? 'Закрыть' : canReaccept ? 'Возобновить' : null,
                    onClick: () => {
                        if (canClose)
                            router.post(route('appeal.close', { appeal: row.id }))
                        else if (canReaccept)
                            router.post(route('appeal.reaccept', { appeal: row.id }))
                    }
                }
            };
        }
    },

    watch: {
        appeals(newData) {
            this.appealList = [...newData.data];
        }
    },
};
</script>

<template>
    <ResourceTable
        id="appeals-table-1"
        caption="Обращения"
        :hasCreateButton="true"
        :hasSearchInput="true"
        :data="appealList"
        :meta="appeals.meta"
        :filters="[
            {
                type: 'date',
                isRange: true,
                label: 'Дата создания',
                name: 'created_at',
            },
            {
                type: 'multiSelectPopup',
                label: 'Отправитель',
                name: 'sender_id',
                labelKey: 'full_name',
                caption: 'Отправители',
                placeholder: 'Отправитель: выбрано -',
                url: route('api.appeal.senders.index'),
                hasSearchInput: true,
                filters: [
                    {
                        type: 'multiSelectPopup',
                        label: 'Отправитель',
                        name: 'sender_id',
                        labelKey: 'full_name',
                        caption: 'Отправители',
                        placeholder: 'Отправитель: выбрано -',
                        url: route('api.appeal.senders.index'),
                    }
                ],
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
            {
                type: 'multiSelect',
                label: 'Тема',
                name: 'theme_id',
                placeholder: 'Тема: выбрано -',
                options: themes,
            },
            {
                type: 'multiSelect',
                label: 'Статус',
                name: 'status_id',
                placeholder: 'Статус: выбрано -',
                options: statuses,
            },
        ]"
        :columns="[
            {
                title: 'ID',
                dataIndex: 'id',
                width: '140px',
                hasSort: true,
            },
            {
                title: 'Создана',
                type: 'datetime',
                dataIndex: 'created_at',
                width: '160px',
                filterName: 'created_at',
                sortName: 'created_at',
                hasSort: true,
            },
            {
                title: 'Отправитель',
                width: '250px',
                value: (row) => row.sender.full_name,
                filterName: 'sender_id',
            },
            {
                title: 'Тема',
                width: '300px',
                value: (row) => `${row.theme.group.name}<br>${row.theme.name}`,
                filterName: 'theme_id',
                hasSort: true,
                sortName: 'theme.name',
                hasSort: true,
            },
            {
                title: 'Комментарий',
                dataIndex: 'comment',
            },
            {
                title: 'Статус',
                dataIndex: 'status.name',
                width: '150px',
                filterName: 'status_id',
                sortName: 'status.name',
                hasSort: true,
                cellClasses: (value, row) => (
                    {
                        new:            'text-(--appeal-status-new)',
                        closed:         'text-(--appeal-status-closed)',
                        in_work:        'text-(--appeal-status-work)',
                        reaccepted:     'text-(--appeal-status-reaccepted)',
                    }[row.status.code] ?? ''
                ),
            },
            {
                // Перейти или принять
                type: 'render',
                width: '125px',
                position: 'center-center',
                render: (row) => {
                    const action = this.getAppealActions(row).first;
                    return {
                        component: action.component,
                        props: {
                            text: action.text,
                            onClick: action.onClick,
                        }
                    };
                }
            },
            {
                // Закрыть или возобновить
                type: 'render',
                width: '125px',
                position: 'center-center',
                render: (row) => {
                    const action = this.getAppealActions(row).second;
                    return {
                        component: action.component,
                        props: {
                            text: action.text,
                            onClick: action.onClick,
                        }
                    };
                }
            },
        ]"
        :channels="[
            {
                name: 'appeals',
                event: '.appeal.created',
                private: true,
                onEvent: (data) => appealList.unshift(data),
                enabled: hasPermission('appeal_work'),
            },
            {
                name: 'statuses',
                event: '.status.changed',
                onEvent: (data) => {
                    const index = appealList.findIndex(
                        appeal => appeal.id === data.id
                    );

                    if (index !== -1) {
                        appealList[index].status = data.status;
                    }
                },
            },
        ]"
    />
</template>
