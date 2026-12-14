
<script>
import { router } from '@inertiajs/vue3';
import { DashboardLayout } from '@layouts';

export default {
    components: {
        DashboardLayout,
    },

    data() {
        return {
            positions: [
                { x: 50, y: 17 },
                { x: 35, y: 27 },
                { x: 65, y: 29 },
                { x: 49, y: 35 },
                { x: 25, y: 41 },
                { x: 75, y: 42 },
                { x: 39, y: 47 },
                { x: 62, y: 49 },
                { x: 19, y: 57 },
                { x: 80, y: 57 },
                { x: 48, y: 59 },
                { x: 32, y: 67 },
                { x: 68, y: 68 },
                { x: 51, y: 74 },
                { x: 40, y: 81 },
                { x: 60, y: 82 },
            ],
        };
    },

    computed: {
        currentUserId() {
            return this.$page.props.auth?.user?.id;
        },

        decorations() {
            return this.tree.decorations || [];
        },
    },

    methods: {
        isMine(item) {
            return Number(item.user_id) === Number(this.currentUserId);
        },

        parsePosition(item) {
            try {
                const position = typeof item.position === 'string'
                    ? JSON.parse(item.position)
                    : item.position;

                if (
                    Number.isFinite(position?.x) &&
                    Number.isFinite(position?.y) &&
                    position.x >= 0 && position.x <= 100 &&
                    position.y >= 0 && position.y <= 100
                ) {
                    return position;
                }
            } catch {
                // Используем запасную позицию.
            }

            return this.positions[
                this.decorations.indexOf(item) % this.positions.length
            ];
        },

        getDecorationStyle(item) {
            const position = this.parsePosition(item);

            return {
                left: `${position.x}%`,
                top: `${position.y}%`,
            };
        },

        removeDecoration(item) {
            if (!this.isMine(item)) return;

            router.patch(route('christmas-tree.update'), {
                id: item.id,
                delete: true,
            }, {
                preserveScroll: true,
            });
        },
    },
};
</script>

<template>
    <DashboardLayout>
        <div class="christmas-page">
            <div class="tree-scene">
                <div class="tree-aura"></div>

                <div class="tree">
                    <div class="star">★</div>

                    <div class="branches">
                        <div class="branch branch-1"></div>
                        <div class="branch branch-2"></div>
                        <div class="branch branch-3"></div>
                        <div class="branch branch-4"></div>
                        <div class="branch branch-5"></div>
                        <div class="branch branch-6"></div>
                    </div>

                    <div class="garlands">
                        <div class="garland garland-1"></div>
                        <div class="garland garland-2"></div>
                        <div class="garland garland-3"></div>
                    </div>

                    <div class="tree-decorations">
                        <div
                            v-for="item in decorations"
                            :key="item.id"
                            class="ornament"
                            :class="{ 'my-ornament': isMine(item) }"
                            :style="getDecorationStyle(item)"
                            :title="isMine(item) ? 'Ваше украшение' : 'Украшение участника'"
                        >
                            <span>{{ item.decoration }}</span>

                            <button
                                v-if="isMine(item)"
                                class="remove-ornament"
                                title="Убрать украшение"
                                @click="removeDecoration(item)"
                            >×</button>
                        </div>
                    </div>

                    <div class="trunk"></div>
                </div>

                <div class="tree-shadow"></div>
            </div>
        </div>
    </DashboardLayout>
</template>

<style lang="scss" scoped>
.christmas-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 70px);
    padding: 20px;
    overflow: hidden;
    background: transparent;
}

.tree-scene {
    position: relative;
    display: flex;
    justify-content: center;
    width: min(100%, 550px);
    height: 610px;
}

.tree-aura {
    position: absolute;
    top: 10%;
    width: 75%;
    height: 75%;
    border-radius: 50%;
    background: rgba(25, 180, 103, .14);
    filter: blur(85px);
}

.tree {
    position: relative;
    width: 410px;
    max-width: 100%;
    height: 510px;
    margin-top: 45px;
    filter: drop-shadow(0 15px 20px rgba(0, 0, 0, .35));

    // Звезда
    .star {
        position: absolute;
        z-index: 12;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        color: #ffe28a;
        font-size: 65px;
        line-height: 1;
        text-shadow:
            0 0 8px #fff3b1,
            0 0 25px #ffcf52,
            0 0 55px rgba(255, 190, 53, .8);
        animation: star-glow 2s ease-in-out infinite alternate;
    }

    // Ветки
    .branches {
        position: absolute;
        inset: 0;
    }

    .branch {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);

        background:
            radial-gradient(
                ellipse at 50% 10%,
                rgba(56, 155, 94, .8),
                transparent 60%
            ),
            linear-gradient(
                100deg,
                #06442f,
                #117448 35%,
                #168653 50%,
                #075438 80%,
                #03412c
            );

        clip-path: polygon(
            50% 0,
            57% 13%,
            66% 20%,
            61% 23%,
            75% 34%,
            68% 37%,
            84% 49%,
            76% 52%,
            100% 100%,
            0 100%,
            24% 52%,
            16% 49%,
            32% 37%,
            25% 34%,
            39% 23%,
            34% 20%,
            43% 13%
        );

        filter: drop-shadow(0 8px 4px rgba(0, 0, 0, .18));

        &::after {
            content: '';
            position: absolute;
            inset: 5% 10% 12%;
            background:
                repeating-linear-gradient(
                    110deg,
                    transparent 0 8px,
                    rgba(132, 204, 148, .08) 9px 10px
                );
            opacity: .8;
        }
    }

    .branch-1 {
        z-index: 1;
        top: 0;
        width: 155px;
        height: 165px;
    }

    .branch-2 {
        z-index: 2;
        top: 65px;
        width: 230px;
        height: 190px;
    }

    .branch-3 {
        z-index: 3;
        top: 135px;
        width: 300px;
        height: 205px;
    }

    .branch-4 {
        z-index: 4;
        top: 210px;
        width: 360px;
        height: 210px;
    }

    .branch-5 {
        z-index: 5;
        top: 280px;
        width: 400px;
        height: 205px;
    }

    .branch-6 {
        z-index: 6;
        top: 345px;
        width: 410px;
        height: 165px;

        background:
            linear-gradient(
                100deg,
                #06432e,
                #0d7549 48%,
                #03432d
            );
    }

    // Гирлянды
    .garlands {
        position: absolute;
        z-index: 8;
        inset: 0;
        pointer-events: none;
    }

    .garland {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        border-bottom: 3px solid rgba(255, 218, 126, .95);
        border-radius: 0 0 50% 50%;
        filter: drop-shadow(0 0 5px rgba(255, 213, 106, .7));
    }

    .garland-1 {
        top: 120px;
        width: 150px;
        height: 75px;
    }

    .garland-2 {
        top: 220px;
        width: 200px;
        height: 85px;
    }

    .garland-3 {
        top: 325px;
        width: 290px;
        height: 95px;
    }

    // Пользовательские украшения
    .tree-decorations {
        position: absolute;
        z-index: 11;
        inset: 0;
    }

    .ornament {
        position: absolute;
        transform: translate(-50%, -50%);
        font-size: 27px;
        line-height: 1;
        filter: drop-shadow(0 3px 4px rgba(0, 0, 0, .5));
        transition: transform .2s ease;

        &:hover {
            z-index: 15;
            transform: translate(-50%, -50%) scale(1.4);
        }
    }

    .my-ornament {
        cursor: pointer;

        &:hover .remove-ornament {
            opacity: 1;
        }
    }

    .remove-ornament {
        position: absolute;
        top: -12px;
        right: -14px;
        width: 19px;
        height: 19px;
        border: 1px solid rgba(255, 255, 255, .6);
        border-radius: 50%;
        background: #b83c45;
        color: white;
        font-size: 14px;
        line-height: 15px;
        opacity: 0;
        cursor: pointer;
    }

    // Ствол
    .trunk {
        position: absolute;
        z-index: 7;
        bottom: -40px;
        left: 50%;
        width: 52px;
        height: 90px;
        transform: translateX(-50%);
        border-radius: 5px;
        background: linear-gradient(
            90deg,
            #4a2818,
            #98603b 48%,
            #492718
        );
    }
}

.tree-shadow {
    position: absolute;
    bottom: 17px;
    width: 95%;
    height: 30px;
    border-radius: 50%;
    background: rgba(225, 246, 235, .15);
    filter: blur(13px);
}

// Анимации
@keyframes star-glow {
    to {
        filter: brightness(1.35);
        transform: translateX(-50%) scale(1.08);
    }
}
</style>
