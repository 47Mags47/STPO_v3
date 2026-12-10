<script>
import { ResourceForm } from '@components'

export default {
    components: {
        ResourceForm
    }
}
</script>

<template>
    <ResourceForm
        :inputs="[
            {
                type: 'multiSelectPopup',
                filters: [
                    {
                        type: 'date'
                    },
                    {
                        type: 'multiSelectPopup',
                    }
                ]
            },
            {
                type: 'date'
            }
        ]"
    />
</template>

<style lang="sass" scoped>
</style>
