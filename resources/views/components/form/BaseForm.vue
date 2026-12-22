<script>
import { Form } from "@inertiajs/vue3";

export default {
    components: {
        Form,
    },
    slots: ["header", "content", "footer"],
    props: {
        id: {
            type: String,
            default: null
        },
        classes: {
            type: [String, Array, Object],
            default: null,
        },
        containerClasses: {
            type: [String, Array, Object],
            default: "form-container",
        },
        header: {
            type: String,
            default: null,
        },

        action: {
            type: [Function, String],
            default: () => {},
        },
        method: {
            type: String,
            default: "POST",
            validator(value) {
                return ["GET", "POST", "PUT", "DELETE"].includes(
                    value.toUpperCase(),
                );
            },
        },
    },
};
</script>

<template>
    <div :class="containerClasses" class="form-container">
        <Form
            :class="classes"
            :method="method.toUpperCase()"
            :action
            :id
            v-bind="$attrs"
        >
            <div v-if="'header' in $slots || header !== null" class="slot-form-header-container">
                <template v-if="'header' in $slots">
                    <slot name="header" />
                </template>
                <template v-if="header !== null">
                    <h3>{{ header }}</h3>
                </template>
            </div>
            <div v-if="'content' in $slots" class="slot-form-body-container">
                <slot name="content" />
            </div>
            <div v-if="'footer' in $slots" class="slot-form-footer-container">
                <slot name="footer" />
            </div>
        </Form>
    </div>
</template>

<style lang="sass" scoped>
.form-container
    width: 100%
    min-height: 100%

    padding-top: 25px
    padding-left: calc( (100% - 550px - 50px) / 2 )
    padding-right: calc( (100% - 550px - 50px) / 2 )
    padding-bottom: 25px

    form
        box-shadow: var(--shadow-color)
        .slot-form-header-container
            padding-bottom: 20px
            text-align: center
            font-weight: bold
            font-size: 20px
        .slot-form-footer-container
            margin-top: 10px
</style>
