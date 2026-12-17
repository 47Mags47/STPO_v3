<script>
import { defineAsyncComponent } from 'vue';
import TableTd                  from '../components/TableTd.vue';
import Button                   from '../../../button/Button.vue';
import Ico                      from '../../../other/Ico.vue';

export default {
    components: {
        TableTd,
        Button,
        Ico,
    },

    props: {
        position: {
            type: String,
            default: 'center-center'
        },
        ico: {
            type: [String, Function],
            default: 'circle'
        },
        text: {
            type: String,
            default: ''
        },
        onClick: {
            type: Function,
            default: () => { }
        },
        row: {
            type: Object,
            default: () => ({ })
        },
        isVisible: {
            type: [Boolean, Function],
            default: true
        },
        color: {
            type: [String, Function],
            default: 'blue',
            validator(value){
                return typeof value === 'function'
                    || ['blue', 'red'].includes(value)
            }
        }
    },

    slots: ['default'],

    computed:{
        checkVisible(){
            if(typeof this.isVisible === 'boolean')
                return this.isVisible

            if(typeof this.isVisible === 'function')
                return this.isVisible(this.row)
        },
        icoValue() {
            if(typeof this.ico === 'string')
                return this.ico

            if(typeof this.ico === 'function') {
                if (typeof this.ico(this.row) === 'string')
                    return this.ico(this.row)

                console.error('значение функции ico должно быть типа string')
                return 'circle'
            }
        },
        colorValue() {
            if(typeof this.color === 'string')
                return this.color

            if(typeof this.color === 'function') {
                if (typeof this.color(this.row) === 'string')
                    return this.color(this.row)

                console.error('значение функции color должно быть типа string')
                return 'circle'
            }
        }
    },

    methods: {
        buttonClickHandler(){
            this.onClick(this.row)
        }
    }
}
</script>

<template>
    <TableTd
        class="table-button-cell"
        :position
    >
        <template v-if="checkVisible">
            <template v-if="'default' in $slots">
                <slot name="default" />
            </template>
            <template v-else>
                <Button v-if="colorValue === 'blue' && icoValue !== 'circle'" type="main" :onclick="buttonClickHandler" >
                    <Ico :type="icoValue" />
                </Button>
                <Button v-else-if="colorValue === 'blue' && text" type="main" :onclick="buttonClickHandler" >
                    <span class="p-2!"> {{ text }} </span>
                </Button>

                <Button v-if="colorValue === 'red' && icoValue !== 'circle'" type="red" :onclick="buttonClickHandler" >
                    <Ico v-if="icoValue" :type="icoValue" />
                </Button>
                <Button v-else-if="colorValue === 'red' && text" type="red" :onclick="buttonClickHandler" >
                    <span class="p-2!"> {{ text }} </span>
                </Button>
            </template>
        </template>
    </TableTd>
</template>
