<script>
import BasePopup from '../../../../popup/BasePopup.vue';
import Button from '../../../../button/Button.vue';

export default {
    components: {
        BasePopup,
        Button
    },

    props: {
        row: {
            type: Object,
            default: {}
        },

        onClose: {
            type: Function,
            default: () => {}
        },
        onDelete: {
            type: Function,
            default: () => {}
        },
    }
}
</script>

<template>
    <BasePopup
        width="500px"
        height="fit-content"
        :onClose="() => onClose(row)"
    >
        <div class="popup-delete-warning-wrapper">
            <section class="popup-delete-warning-content">
                <div class="popup-delete-warning-description">
                    <p>
                        Вы действительно хотите удалить эту запись?
                    </p>
                    <div class="popup-delete-warning">
                        <p>
                            Производные записи также будут удалены!
                        </p>
                    </div>
                </div>

                <div class="popup-delete-warning-list">
                    <table class="popup-delete-warning-list">
                        <thead>
                            <tr>
                                <th> Сущность </th>
                                <th> Количество </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="row_deleted in row.records_deleted" :key="row_deleted.name">
                                <td> {{ row_deleted.name }}  </td>
                                <td> {{ row_deleted.count }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="popup-delete-warning-actions">
                <Button type="red" text="удалить" @click="() => onDelete(row, true)"/>
                <Button type="main" text="отмена" @click="() => onClose(row)"/>
            </div>
        </div>
    </BasePopup>
</template>

<style lang="sass" scoped>
.popup-delete-warning-wrapper
    height: 100%
    width: 100%
    background-color: var(--background)
    padding: 1.5rem
    display: flex
    flex-direction: column
    gap: 1rem
    justify-content: space-between

    .popup-delete-warning-content
        display: flex
        flex-direction: column
        gap: 1rem

        .popup-delete-warning-description
            display: flex
            flex-direction: column
            gap: 0.3rem

            p
                text-align: center
            > .popup-delete-warning
                padding: 0.4rem 0.6rem
                background-color: var(--warning-background)
                border-left: var(--warning-border)
                border-radius: $border-radius
                color: var(--warning-text)

        .popup-delete-warning-list
            width: 100%
            table-layout: auto
            tr
                th
                    text-align: left
                    padding: 0.2rem 0
                td
                    border: var(--table-border)
                    padding: 0.5rem

                    &:last-child
                        width: 1%
                        white-space: nowrap

    .popup-delete-warning-actions
        display: flex
        justify-content: space-between
        :deep(button)
            width: 150px
</style>
