<script>
import { DateTime } from "luxon";
import { router, usePage } from "@inertiajs/vue3";
import { route } from "ziggy-js"

import { Table, TableRow, TableTd, BlueButton, Ico, ResourceTable } from "@components"

export default {
    components: {
        Table, TableRow, TableTd,
        Ico,
        BlueButton,
        ResourceTable,
    },

    computed: {
        paymentEvents: () => usePage().props.events,
        currentDate: () => DateTime.fromISO(usePage().props.current_date),
    },

    methods: {
        prevMonthButtonClickHandler() {
            const prevDate = this.currentDate.minus({ months: 1 })
            router.get(route('payment.events.index'), {
                month: prevDate.month,
                year: prevDate.year,
            })
        },
        nextMonthButtonClickHandler() {
            const nextDate = this.currentDate.plus({ months: 1 })
            router.get(route('payment.events.index'), {
                month: nextDate.month,
                year: nextDate.year,
            })
        },
        goToBankReports(event){
            router.get(route('payment.bank-reports.index', { event: event.id }))
        },
        hasPermission,
    },
}
</script>

<template>
    <ResourceTable
        caption="Календарь выплат"
        id="payment-event-resource-table"
        :hasSearchInput="false"
        :hasCreateButton="true"
        :hasEditButton="true"
        :hasShowButton="false /* HACK поменять иконку на file */"
        :hasDeleteButton="true"
        :data="paymentEvents.data"
        :meta="paymentEvents.meta"
        :columns="[
            {
                title: 'Дата',
                type: 'date',
                dataIndex: 'in_date',
                width: '120px',
                rowspan: (row, index, data) => {
                    const previous = data[index - 1]

                    if (previous?.in_date === row.in_date) {
                        return 0
                    }

                    return data.filter(item => item.in_date === row.in_date).length
                },
            },
            {
                title: 'код',
                dataIndex: 'payment.code',
                width: '120px',
            },
            {
                title: 'Наименование',
                dataIndex: 'payment.name',
            },
        ]"
        :rowLinks="[
            {
                ico: 'file-archive',
                onClick: goToBankReports
            }
        ]"
    >
        <template #toolbar-left>
            <div class="month-picker-container">
                <BlueButton :onClick="prevMonthButtonClickHandler">
                    <Ico type="arrow-left" />
                </BlueButton>

                <div class="w-[120px] flex items-center justify-center">
                    <span class=""> {{  currentDate.setLocale('ru').toFormat('LLLL yyyy') }} </span>
                </div>

                <BlueButton :onClick="nextMonthButtonClickHandler">
                    <Ico type="arrow-right" />
                </BlueButton>
            </div>
        </template>
        <template #colgroup>
            <col width="100px">
            <col width="auto">
        </template>
    </ResourceTable>
</template>

<style lang="sass" scoped>
.month-picker-container
    display: flex
    align-items: center
    gap: 15px

    font-size: 1.2rem

    span
        white-space: nowrap

    .blue-button
        width: 35px
        flex-shrink: 0
</style>
