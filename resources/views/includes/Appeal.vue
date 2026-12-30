<script>
import { router } from '@inertiajs/vue3';

export default {
    methods: {
        clickHandler() {
            router.get(route('appeal.appeals.index'))
        }
    }
}
</script>

<template>
    <div class="h-full w-fit flex cursor-pointer gap-[5px] items-center group" @click="clickHandler">
        <span class="text-white! group-hover:text-blue-100! text-[16px]! font-bold!">обращения</span>
    </div>
</template>
