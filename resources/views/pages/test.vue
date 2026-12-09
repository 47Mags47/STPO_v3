<script>
import { ResourceForm } from '@components'
import Input from '../components/inputs/input/Input.vue';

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
                label: '123213',
                hidden: true
            }
        ]"
    />
</template>
