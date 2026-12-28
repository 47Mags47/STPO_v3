<script>
import { Form }     from '@components'

export default {
    components: {
        Form
    },
}
</script>

<template>
    <Form
        type="resource"
        header="Новая запись (Источник финансирования)"
        sbm="Добавить"
        :action="route('administrate.financing-types.store')"
        :inputs="[
            {
                type: 'text',
                name: 'name',
                label: 'Наименование',
            },
            {
                type: 'string',
                name: 'asp_name',
                label: 'Наименование в ASP',
            },
            {
                type: 'string',
                name: 'sfr_fsd_code',
                label: 'Код FSD',
            },
        ]"
    />
</template>
