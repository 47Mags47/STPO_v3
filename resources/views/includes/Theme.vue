<script>
import { theme, toggleTheme } from '@/other/theme';
import Ico                    from '../components/other/Ico.vue';
import Button                 from '../components/button/Button.vue'

export default {
    components: {
        Ico,
        Button
    },

    computed: {
        isDark() {
            return theme.value === 'dark';
        },
        currentTheme() {
            return this.isDark ? 'moon' : 'sun'
        }
    },

    methods: {
        toggleTheme,
    },
};
</script>

<template>
    <Button type="main" class="size-[40px]!" @click="toggleTheme">
        <Ico
            v-if="isDark"
            type="moon"
            class="cursor-pointer"
        />
        <Ico
            v-else
            type="sun"
            class="cursor-pointer"
        />
    </Button>
</template>
