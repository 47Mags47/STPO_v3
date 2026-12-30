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
        },

        isVisible: {
            type: Boolean,
            default: true
        }
    }
}
</script>

<template>
    <!-- SIMPLE -->
    <StringInput                v-if     ="type === 'string'                 && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <TextInput                  v-else-if="type === 'text'                   && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <NumberInput                v-else-if="type === 'number'                 && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <NumberBetweenInput         v-else-if="type === 'numberBetween'          && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <PhoneInput                 v-else-if="type === 'phone'                  && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <EmailInput                 v-else-if="type === 'email'                  && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <PasswordInput              v-else-if="type === 'password'               && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <LoginInput                 v-else-if="type === 'login'                  && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <SearchInput                v-else-if="type === 'search'                 && isVisible" v-show="!hidden"                             v-bind="$attrs" />

    <Checkbox                   v-else-if="type === 'checkbox'               && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <Radio                      v-else-if="type === 'radio'                  && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <SwitcherInput              v-else-if="type === 'switcher'               && isVisible" v-show="!hidden"                             v-bind="$attrs" />

    <BigFileInput               v-else-if="type === 'bigFile'                && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <BigFilesInput              v-else-if="type === 'bigFiles'               && isVisible" v-show="!hidden"                             v-bind="$attrs" />

    <!-- SELECTS -->
    <MonthSelect                v-else-if="type === 'monthSelect'            && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <YearSelect                 v-else-if="type === 'yearSelect'             && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <MultiSelect                v-else-if="type === 'multiSelect'            && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <SingleSelect               v-else-if="type === 'singleSelect'           && isVisible" v-show="!hidden"                             v-bind="$attrs" />

    <SingleSelectPopup          v-else-if="type === 'singleSelectPopup'      && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <MultiSelectPopup           v-else-if="type === 'multiSelectPopup'       && isVisible" v-show="!hidden"                             v-bind="$attrs" />

    <!-- FILTERS -->
    <CheckboxFilter             v-else-if="type === 'checkboxFilter'         && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />
    <DateFilter                 v-else-if="type === 'dateFilter'             && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />
    <DateFilter                 v-else-if="type === 'monthFilter'            && isVisible" v-show="!hidden"  mode="month"  hasClear     v-bind="$attrs" />
    <SingleSelectFilter         v-else-if="type === 'singleSelectFilter'     && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />
    <MultiSelectFilter          v-else-if="type === 'multiSelectFilter'      && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />
    <MultiSelectPopupFilter     v-else-if="type === 'multiSelectPopupFilter' && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />
    <NumberBetweenFilter        v-else-if="type === 'numberBetweenFilter'    && isVisible" v-show="!hidden"                hasClear     v-bind="$attrs" />

    <!-- OTHER -->
    <DatePicker                 v-else-if="type === 'date'                   && isVisible" v-show="!hidden"                             v-bind="$attrs" />
    <DatePicker                 v-else-if="type === 'month'                  && isVisible" v-show="!hidden"  mode="month"               v-bind="$attrs" />
</template>
