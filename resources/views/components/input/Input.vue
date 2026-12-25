<script>
import { defineAsyncComponent } from 'vue';

export default {
    inheritAttrs: false,
    components: {
        // SIMPLE
        StringInput:                defineAsyncComponent(() => import('./types/StringInput.vue')),
        TextInput:                  defineAsyncComponent(() => import('./types/TextInput.vue')),
        PhoneInput:                 defineAsyncComponent(() => import('./types/PhoneInput.vue')),
        EmailInput:                 defineAsyncComponent(() => import('./types/EmailInput.vue')),
        PasswordInput:              defineAsyncComponent(() => import('./types/PasswordInput.vue')),
        LoginInput:                 defineAsyncComponent(() => import('./types/LoginInput.vue')),
        NumberInput:                defineAsyncComponent(() => import('./types/NumberInput.vue')),
        NumberBetweenInput:         defineAsyncComponent(() => import('./types/NumberBetween.vue')),
        SearchInput:                defineAsyncComponent(() => import('./types/SearchInput.vue')),

        SwitcherInput:              defineAsyncComponent(() => import('./types/SwitcherInput.vue')),
        Checkbox:                   defineAsyncComponent(() => import('./types/Checkbox.vue')),
        Radio:                      defineAsyncComponent(() => import('./types/RadioButton.vue')),

        BigFilesInput:              defineAsyncComponent(() => import('./types/BigFilesInput.vue')),
        BigFileInput:               defineAsyncComponent(() => import('./types/BigFileInput.vue')),

        // SELECTS
        MonthSelect:                defineAsyncComponent(() => import('./types/select/types/MonthSelect.vue')),
        YearSelect:                 defineAsyncComponent(() => import('./types/select/types/YearSelect.vue')),
        MultiSelect:                defineAsyncComponent(() => import('./types/select/types/MultiSelect.vue')),
        SingleSelect:               defineAsyncComponent(() => import('./types/select/types/SingleSelect.vue')),

        SingleSelectPopup:          defineAsyncComponent(() => import('./types/selectPopup/types/SingleSelectPopup.vue')),
        MultiSelectPopup:           defineAsyncComponent(() => import('./types/selectPopup/types/MultiSelectPopup.vue')),

        // FILTERS
        CheckboxFilter:             defineAsyncComponent(() => import('./types/filter/types/CheckboxFilter.vue')),
        DateFilter:                 defineAsyncComponent(() => import('./types/filter/types/DateFilter.vue')),
        SingleSelectFilter:         defineAsyncComponent(() => import('./types/filter/types/SingleSelectFilter.vue')),
        MultiSelectFilter:          defineAsyncComponent(() => import('./types/filter/types/MultiSelectFilter.vue')),
        MultiSelectPopupFilter:     defineAsyncComponent(() => import('./types/filter/types/MultiSelectPopupFilter.vue')),
        NumberBetweenFilter:        defineAsyncComponent(() => import('./types/filter/types/NumberBetweenFilter.vue')),

        // OTHER
        DatePicker:                 defineAsyncComponent(() => import('./types/datePicker/DatePicker.vue')),
    },

    props: {
        type: {
            type: String,
            default: 'string',
            validator(value) {
                const validTypes = [
                    'string', 'text', 'number', 'numberBetween', 'phone', 'email', 'search', 'password', 'login',
                    'checkbox', 'radio', 'switcher',
                    'bigFile', 'bigFiles',
                    'date', 'month',
                    'monthSelect', 'yearSelect', 'singleSelect', 'multiSelect',
                    'singleSelectPopup', 'multiSelectPopup',
                    'numberBetweenFilter',
                    'checkboxFilter',
                    'dateFilter', 'monthFilter',
                    'singleSelectFilter',
                    'multiSelectFilter', 'multiSelectPopupFilter',
                ];

                if (!validTypes.includes(value)) {
                    console.error(`Недействительный тип "${value}"!`);
                    return false;
                }

                return true;
            },
        },

        hidden: {
            type: Boolean,
            default: false,
        }
    }
}
</script>

<template>
    <!-- SIMPLE -->
    <StringInput                v-if="type === 'string'                 " v-show="!hidden"                             v-bind="$attrs" />
    <TextInput                  v-if="type === 'text'                   " v-show="!hidden"                             v-bind="$attrs" />
    <NumberInput                v-if="type === 'number'                 " v-show="!hidden"                             v-bind="$attrs" />
    <NumberBetweenInput         v-if="type === 'numberBetween'          " v-show="!hidden"                             v-bind="$attrs" />
    <PhoneInput                 v-if="type === 'phone'                  " v-show="!hidden"                             v-bind="$attrs" />
    <EmailInput                 v-if="type === 'email'                  " v-show="!hidden"                             v-bind="$attrs" />
    <PasswordInput              v-if="type === 'password'               " v-show="!hidden"                             v-bind="$attrs" />
    <LoginInput                 v-if="type === 'login'                  " v-show="!hidden"                             v-bind="$attrs" />
    <SearchInput                v-if="type === 'search'                 " v-show="!hidden"                             v-bind="$attrs" />

    <Checkbox                   v-if="type === 'checkbox'               " v-show="!hidden"                             v-bind="$attrs" />
    <Radio                      v-if="type === 'radio'                  " v-show="!hidden"                             v-bind="$attrs" />
    <SwitcherInput              v-if="type === 'switcher'               " v-show="!hidden"                             v-bind="$attrs" />

    <BigFileInput               v-if="type === 'bigFile'                " v-show="!hidden"                             v-bind="$attrs" />
    <BigFilesInput              v-if="type === 'bigFiles'               " v-show="!hidden"                             v-bind="$attrs" />

    <!-- SELECTS -->
    <MonthSelect                v-if="type === 'monthSelect'            " v-show="!hidden"                             v-bind="$attrs" />
    <YearSelect                 v-if="type === 'yearSelect'             " v-show="!hidden"                             v-bind="$attrs" />
    <MultiSelect                v-if="type === 'multiSelect'            " v-show="!hidden"                             v-bind="$attrs" />
    <SingleSelect               v-if="type === 'singleSelect'           " v-show="!hidden"                             v-bind="$attrs" />

    <SingleSelectPopup          v-if="type === 'singleSelectPopup'      " v-show="!hidden"                             v-bind="$attrs" />
    <MultiSelectPopup           v-if="type === 'multiSelectPopup'       " v-show="!hidden"                             v-bind="$attrs" />

    <!-- FILTERS -->
    <CheckboxFilter             v-if="type === 'checkboxFilter'         " v-show="!hidden"                hasClear     v-bind="$attrs" />
    <DateFilter                 v-if="type === 'dateFilter'             " v-show="!hidden"                hasClear     v-bind="$attrs" />
    <DateFilter                 v-if="type === 'monthFilter'            " v-show="!hidden"  mode="month"  hasClear     v-bind="$attrs" />
    <SingleSelectFilter         v-if="type === 'singleSelectFilter'     " v-show="!hidden"                hasClear     v-bind="$attrs" />
    <MultiSelectFilter          v-if="type === 'multiSelectFilter'      " v-show="!hidden"                hasClear     v-bind="$attrs" />
    <MultiSelectPopupFilter     v-if="type === 'multiSelectPopupFilter' " v-show="!hidden"                hasClear     v-bind="$attrs" />
    <NumberBetweenFilter        v-if="type === 'numberBetweenFilter'    " v-show="!hidden"                hasClear     v-bind="$attrs" />

    <!-- OTHER -->
    <DatePicker                 v-if="type === 'date'                   " v-show="!hidden"                             v-bind="$attrs" />
    <DatePicker                 v-if="type === 'month'                  " v-show="!hidden"  mode="month"               v-bind="$attrs" />
</template>
