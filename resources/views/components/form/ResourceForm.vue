<script>
import VerticalForm from "./VerticalForm.vue";
import Button from "../button/Button.vue";
import Input from "../input/Input.vue";
import { defineAsyncComponent } from "vue";

export default {
    slots: ["default"],

    components: {
        VerticalForm,
        Button,
        Input,

        FormItem:               defineAsyncComponent(() => import('../other/FormItem.vue')),
    },

    props: {
        inputs: {
            type: Array,
            default() {
                return [];
            },
        },
        sbm: {
            type: String,
            default: "Сохранить",
        },
        sbmDisabled: {
            type: Boolean,
            default: false,
        },
        hasSubmit: {
            type: Boolean,
            default: true,
        },
        id: {
            type: String,
            default: null
        },
    },

    methods: {
        prepareProps(input) {
            const { type, label, ...rest } = input;

            if(this.id !== null)
                rest.form = this.id

            return rest;
        },
        getFormItemOrientation(input) {
            if (input.type === "checkbox") return "horizontal-reverse";
        },
    },

};
</script>

<template>
    <VerticalForm :id>
        <template v-for="(_, name) in $slots" #[name]="slotData">
            <slot :name="name" v-bind="slotData || {}" />
        </template>

        <template v-if="!('content' in $slots)" #content>
            <FormItem
                v-for="input in inputs"
                :name="input.name"
                :label="input.label"
                :for="input.type === 'checkbox' ? ( input.id ?? input.name ) : null"
                :class="{ '[&_label]:cursor-pointer': input.type === 'checkbox' }"
                :orientation="getFormItemOrientation(input)"
            >
                <Input                :type="input.type"        v-bind="prepareProps(input)" />
            </FormItem>
            <Button type="main" v-if="hasSubmit" class="submit-button" :disabled="sbmDisabled" isSubmit>{{ sbm }}</Button>
        </template>
    </VerticalForm>
</template>

<style lang="sass" scoped>
:deep(.submit-button.button)
    width: 100%
</style>
