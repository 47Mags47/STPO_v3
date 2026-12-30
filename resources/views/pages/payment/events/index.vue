<script>
import { DateTime }             from 'luxon';
import { router, usePage }      from '@inertiajs/vue3';
import { route }                from 'ziggy-js'
import { Button, Ico, Table }   from '@components'

export default {
    components: {
        Ico,
        Button,
        Table,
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
    <Table
        header="Календарь выплат"
        id="payment-event-resource-table"
        :hasCreateButton="hasPermission('payment_admin')"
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
                    const in_date = row.in_date

                    if (index > 0 && data[index - 1].in_date === in_date)
                        return 0

                    let count = 1

                    for (let i = index + 1; i < data.length; i++) {
                        if (data[i].in_date !== in_date) break
                        count++
                    }

                    return count;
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
                ico: 'landmark',
                onClick: goToBankReports,
                isVisible: hasPermission('payment_admin')
            }
        ]"
    >
        <template #toolbar-left>
            <div class="month-picker-container">
                <Button type="main" :onClick="prevMonthButtonClickHandler">
                    <Ico type="arrow-left" />
                </Button>

                <div class="w-[120px] flex items-center justify-center">
                    <span class=""> {{  currentDate.setLocale('ru').toFormat('LLLL yyyy') }} </span>
                </div>

                <Button type="main" :onClick="nextMonthButtonClickHandler">
                    <Ico type="arrow-right" />
                </Button>
            </div>
        </template>
        <template #colgroup>
            <col width="100px">
            <col width="auto">
        </template>
    </Table>
</template>

<style lang="sass" scoped>
.month-picker-container
    display: flex
    align-items: center
    gap: 15px

    font-size: 1.2rem

    span
        white-space: nowrap

    :deep(button)
        width: 35px
        flex-shrink: 0
</style>
