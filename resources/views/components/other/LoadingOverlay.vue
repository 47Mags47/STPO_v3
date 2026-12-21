
<script>
import { watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { httpLoading } from '@/helpers/http';

export default {
    props: {
        // Если указан, то это локальные оверлеи
        // Если null, это inertia-переход
        requestId: {
            type: String,
            default: null,
        },

        isFullSize: {
            type: Boolean,
            default: true
        },

        position: {
            type: [String, Object],
            default: 'center'
        },
    },

    data() {
        return {
            isLoading: false,
            startedAt: null,
            timerInterval: null,
            timer: 0,


            activeVisits: new Set(),
        };
    },

    methods: {
        startTimer() {
            if (this.isLoading) return;

            this.timer = 0;
            this.startedAt = performance.now();

            this.timerInterval = setInterval(() => {
                this.timer = performance.now() - this.startedAt;
            }, 10);

            this.isLoading = true;
        },

        stopTimer() {
            clearInterval(this.timerInterval);
            this.timerInterval = null;
            this.isLoading = false;
        },

        updateLoading() {
            const hasHttpRequest = this.requestId
                ? !!httpLoading.requests.value[this.requestId]
                : false;

            const hasInertiaRequest = !this.requestId && this.activeVisits.size > 0;

            if (hasHttpRequest || hasInertiaRequest) {
                this.startTimer();
            } else {
                this.stopTimer();
            }
        },

        setPosition() {
            this.$nextTick(() => {
                const overlay = this.$refs.overlay;
                if (!overlay) return;

                const parent = overlay.parentElement;
                const parentWidth = parent.clientWidth;
                const parentHeight = parent.clientHeight;

                const width = overlay.offsetWidth;
                const height = overlay.offsetHeight;

                let left = (parentWidth - width) / 2;
                let top = (parentHeight - height) / 2;

                if (typeof this.position === 'object') {
                    left = this.position.left ?? left;
                    top = this.position.top ?? top;
                } else {
                    switch (this.position) {
                        case 'top':
                            top = 0;
                            break;
                        case 'bottom':
                            top = parentHeight - height;
                            break;
                        case 'left':
                            left = 0;
                            break;
                        case 'right':
                            left = parentWidth - width;
                            break;
                    }
                }

                overlay.style.left = typeof left === 'number' ? `${left}px` : left;
                overlay.style.top = typeof top === 'number' ? `${top}px` : top;
            });
        },
    },

    computed: {
        formattedTime() {
            return (this.timer / 1000).toFixed(2);
        },
    },

    watch: {
        isLoading(value) {
            if (value) this.setPosition();
        },
    },

    mounted() {
        if (this.requestId) {
            this.unwatchHttpLoading = watch(
                () => httpLoading.requests.value[this.requestId],
                () => this.updateLoading(),
                { immediate: true }
            );
        } else {
            this.unsubscribeStart = router.on('start', event => {
                const visit = event.detail.visit;

                this.activeVisits.add(visit);
                this.updateLoading();
            });

            this.unsubscribeFinish = router.on('finish', event => {
                this.activeVisits.delete(event.detail.visit);
                this.updateLoading();
            });
        }
    },

    unmounted() {
        this.unsubscribeStart?.();
        this.unsubscribeFinish?.();
        this.unwatchHttpLoading?.();

        this.activeVisits.clear();
        this.stopTimer();
    },
};
</script>

<template>
    <!-- HACK если isFullSize = true телепортировать в body -->
    <div
        v-if="isLoading"
        :class="isFullSize ? 'fixed inset-0' : 'absolute size-full'"
        class="z-[10000]
            text-(--overlay-text-color) font-bold text-xl
            bg-black/10 backdrop-blur-[1px]"
    >
        <div ref="overlay" class="relative size-36 p-3! flex flex-col bg-black/40 rounded-xl">
            <div class="relative w-full aspect-square">
                <div
                    class="absolute inset-0 rounded-full border-[6px]
                        border-[var(--border-color)]"
                ></div>

                <div
                    class="absolute inset-0 animate-spin rounded-full
                        border-[10px] border-transparent border-t-white"
                ></div>

                <div class="absolute inset-0 flex items-center justify-center">
                    <span>{{ formattedTime }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<style lang="sass" scoped>
</style>
