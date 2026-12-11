
<script>
import { router } from '@inertiajs/vue3';
import { DashboardLayout } from '@layouts';

export default {
    components: {
        DashboardLayout,
    },

    props: {
        tree: {
            type: Object,
            required: true,
        },
    },

    data() {
        return {
            selectedDecoration: '🔴',
            decorationsList: ['🔴', '🟡', '🔵', '🟣', '🟢', '⭐', '🎀', '❄️', '🧸'],
            positions: [
                { x: 50, y: 19 },
                { x: 35, y: 31 },
                { x: 65, y: 31 },
                { x: 23, y: 45 },
                { x: 77, y: 45 },
                { x: 42, y: 48 },
                { x: 58, y: 48 },
                { x: 32, y: 62 },
                { x: 68, y: 62 },
                { x: 50, y: 68 },
                { x: 18, y: 75 },
                { x: 82, y: 75 },
                { x: 40, y: 82 },
                { x: 60, y: 82 },
            ],
            isDecorating: false,
        };
    },

    computed: {
        currentUserId() {
            return this.$page.props.auth?.user?.id;
        },

        myDecorations() {
            return this.tree.decorations.filter(
                item => item.user_id === this.currentUserId
            );
        },

        canAddDecoration() {
            return this.myDecorations.length < 3;
        },

        decorations() {
            return this.tree.decorations;
        },
    },

    methods: {
        getDecorationStyle(item, index) {
            let position;

            try {
                position = JSON.parse(item.position);
            } catch {
                position = null;
            }

            let x = position?.x;
            let y = position?.y;

            if (
                !Number.isFinite(x) ||
                !Number.isFinite(y) ||
                x < 0 || x > 100 ||
                y < 0 || y > 100
            ) {
                const fallback = this.positions[index % this.positions.length];
                x = fallback.x;
                y = fallback.y;
            }

            return {
                left: `${x}%`,
                top: `${y}%`,
            };
        },

        addDecoration() {
            if (!this.canAddDecoration || this.isDecorating) return;

            const occupied = this.decorations.map(item => {
                try {
                    return JSON.parse(item.position);
                } catch {
                    return null;
                }
            });

            const position = this.positions.find(point =>
                !occupied.some(item =>
                    item && item.x === point.x && item.y === point.y
                )
            ) || this.positions[this.decorations.length % this.positions.length];

            this.isDecorating = true;

            router.patch(route('christmas-tree.update'), {
                decoration: this.selectedDecoration,
                position: JSON.stringify(position),
            }, {
                preserveScroll: true,
                onFinish: () => {
                    this.isDecorating = false;
                },
            });
        },

        removeDecoration(item) {
            if (item.user_id !== this.currentUserId) return;

            router.patch(route('christmas-tree.update'), {
                id: item.id,
                delete: true,
            }, {
                preserveScroll: true,
            });
        },

        isMine(item) {
            return item.user_id === this.currentUserId;
        },
    },
};
</script>

<template>
    <DashboardLayout>
        <div class="christmas-page">
            <div class="snow-layer">
                <span v-for="n in 35" :key="n" class="snowflake"
                    :style="{
                        left: `${(n * 37) % 100}%`,
                        animationDelay: `${(n % 9) * -1.7}s`,
                        animationDuration: `${8 + (n % 8)}s`,
                        opacity: 0.3 + (n % 6) * 0.1,
                    }">
                    ❄
                </span>
            </div>

            <header class="christmas-header">
                <div class="header-decoration">✦　❄　✦</div>

                <div class="header-title">
                    <span class="header-overline">STPO · WINTER MAGIC</span>
                    <h1>Наша новогодняя ёлка</h1>
                    <p>
                        Создадим праздник вместе
                    </p>
                </div>

                <div class="header-decoration">✦　❄　✦</div>
            </header>

            <main class="christmas-content">
                <section class="tree-section">
                    <div class="tree-glow"></div>

                    <div class="tree-scene">
                        <div class="tree-star">★</div>

                        <div class="tree">
                            <div class="tree-layer layer-one"></div>
                            <div class="tree-layer layer-two"></div>
                            <div class="tree-layer layer-three"></div>
                            <div class="tree-layer layer-four"></div>
                            <div class="tree-layer layer-five"></div>

                            <div class="garland garland-one"></div>
                            <div class="garland garland-two"></div>
                            <div class="garland garland-three"></div>

                            <div class="tree-lights">
                                <span v-for="n in 24" :key="n"
                                    :class="`light light-${n % 5}`"
                                    :style="{
                                        left: `${12 + ((n * 29) % 76)}%`,
                                        top: `${15 + ((n * 17) % 70)}%`,
                                        animationDelay: `${n * 0.13}s`,
                                    }">
                                </span>
                            </div>

                            <div class="tree-decorations">
                                <div
                                    v-for="(item, index) in decorations"
                                    :key="item.id"
                                    class="tree-ornament"
                                    :class="{ 'my-ornament': isMine(item) }"
                                    :style="getDecorationStyle(item, index)"
                                    :title="`${item.user?.first_name || item.user?.name || 'Участник'}${isMine(item) ? ' — ваше украшение' : ''}`"
                                >
                                    <span>{{ item.decoration }}</span>

                                    <button
                                        v-if="isMine(item)"
                                        class="remove-ornament"
                                        title="Снять украшение"
                                        @click="removeDecoration(item)"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>

                            <div class="tree-trunk"></div>
                        </div>

                        <div class="tree-ground"></div>

                        <div class="tree-gifts">
                            <div class="gift gift-red">
                                <div class="gift-ribbon"></div>
                            </div>
                            <div class="gift gift-gold">
                                <div class="gift-ribbon"></div>
                            </div>
                            <div class="gift gift-blue">
                                <div class="gift-ribbon"></div>
                            </div>
                        </div>
                    </div>

                    <div class="tree-caption">
                        <span>✧</span>
                        <span>Каждое украшение — частичка общего праздника</span>
                        <span>✧</span>
                    </div>
                </section>

                <aside class="decoration-panel">
                    <div class="panel-heading">
                        <span class="panel-icon">🎄</span>
                        <div>
                            <h2>Твоё украшение</h2>
                            <p>Добавь немного волшебства</p>
                        </div>
                    </div>

                    <div class="panel-divider"></div>

                    <div class="decoration-counter">
                        <div>
                            <span class="counter-title">Твои украшения</span>
                            <span class="counter-subtitle">Максимум 3 на ёлку</span>
                        </div>

                        <div class="counter-value">
                            <strong>{{ myDecorations.length }}</strong>
                            <span>/ 3</span>
                        </div>
                    </div>

                    <div class="counter-progress">
                        <span :style="{ width: `${myDecorations.length / 3 * 100}%` }"></span>
                    </div>

                    <div class="panel-divider"></div>

                    <div class="picker-title">Выбери украшение</div>

                    <div class="decoration-picker">
                        <button
                            v-for="item in decorationsList"
                            :key="item"
                            class="decoration-option"
                            :class="{ selected: selectedDecoration === item }"
                            @click="selectedDecoration = item"
                        >
                            {{ item }}
                        </button>
                    </div>

                    <button
                        class="add-button"
                        :disabled="!canAddDecoration || isDecorating"
                        @click="addDecoration"
                    >
                        <span v-if="isDecorating" class="button-spinner"></span>
                        <span v-else>✦</span>

                        {{ isDecorating ? 'Добавляем...' : canAddDecoration ? 'Повесить на ёлку' : 'Все украшения размещены' }}
                    </button>

                    <p class="panel-hint" v-if="canAddDecoration">
                        Твоё украшение появится на общей ёлке и будет видно всем участникам.
                    </p>

                    <p class="panel-hint limit-hint" v-else>
                        Ты уже разместил все три украшения. Но можешь любоваться общей ёлкой!
                    </p>

                    <div class="panel-divider"></div>

                    <div class="my-items-title">
                        <span>Твои украшения на ёлке</span>
                        <span class="items-count">{{ myDecorations.length }}</span>
                    </div>

                    <div v-if="myDecorations.length" class="my-items">
                        <div
                            v-for="item in myDecorations"
                            :key="item.id"
                            class="my-item"
                        >
                            <span class="my-item-emoji">{{ item.decoration }}</span>
                            <span class="my-item-name">Моё украшение</span>
                            <button
                                class="my-item-remove"
                                title="Снять украшение"
                                @click="removeDecoration(item)"
                            >
                                ×
                            </button>
                        </div>
                    </div>

                    <div v-else class="empty-items">
                        <span>✨</span>
                        <p>Пока здесь пусто</p>
                        <small>Будь первым, кто украсит ёлку!</small>
                    </div>
                </aside>
            </main>

            <footer class="christmas-footer">
                <div class="footer-stars">✧　✦　✧</div>
                <p>Пусть этот Новый год принесёт радость, тепло и исполнение желаний!</p>
                <span>С любовью, STPO ♥</span>
            </footer>
        </div>
    </DashboardLayout>
</template>

<style scoped>
.christmas-page {
    --gold: #f8d77b;
    --gold-light: #fff0bd;
    --green: #0c633e;
    --deep-green: #073d2d;
    --red: #c83e4d;

    position: relative;
    min-height: calc(100vh - 70px);
    overflow: hidden;
    padding: 35px 28px 25px;
    color: #f8f3e7;
    background:
        radial-gradient(ellipse at 50% 35%, rgba(19, 105, 72, .24), transparent 55%),
        radial-gradient(ellipse at 50% 100%, rgba(11, 64, 48, .3), transparent 55%),
        linear-gradient(145deg, #102c2b, #10221f 55%, #172b2b);
    border-radius: 18px;
}

.snow-layer {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
}

.snowflake {
    position: absolute;
    top: -30px;
    color: #fff;
    font-size: 15px;
    animation: snowfall linear infinite;
    pointer-events: none;
}

@keyframes snowfall {
    0% {
        transform: translate3d(0, -20px, 0) rotate(0);
    }
    100% {
        transform: translate3d(35px, 900px, 0) rotate(360deg);
    }
}

.christmas-header {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 30px;
    text-align: center;
    margin-bottom: 30px;
}

.header-decoration {
    color: var(--gold);
    font-size: 19px;
    opacity: .8;
}

.header-overline {
    color: var(--gold);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 5px;
}

.header-title h1 {
    margin: 8px 0;
    color: #fff6dd;
    font-family: Georgia, serif;
    font-size: clamp(26px, 3vw, 39px);
    font-weight: 400;
    letter-spacing: .5px;
    text-shadow: 0 3px 20px rgba(248, 215, 123, .2);
}

.header-title p {
    margin: 0;
    color: #b7c9bd;
    font-family: Georgia, serif;
    font-size: 15px;
    font-style: italic;
}

.christmas-content {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 35px;
    max-width: 1150px;
    margin: 0 auto;
    align-items: center;
}

.tree-section {
    position: relative;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.tree-glow {
    position: absolute;
    top: 10%;
    width: 75%;
    height: 70%;
    border-radius: 50%;
    background: rgba(31, 174, 107, .13);
    filter: blur(75px);
}

.tree-scene {
    position: relative;
    width: min(100%, 510px);
    height: 570px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.tree {
    position: relative;
    width: 390px;
    max-width: 100%;
    height: 490px;
    margin-top: 40px;
    filter: drop-shadow(0 15px 20px rgba(0, 0, 0, .35));
}

.tree-layer {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    background:
        linear-gradient(100deg, #06442e 0%, #0c7046 27%, #138452 48%, #075638 75%, #03432d 100%);
    border-radius: 48% 48% 12% 12%;
    clip-path: polygon(50% 0, 100% 100%, 0 100%);
    box-shadow: inset 0 0 30px rgba(0, 0, 0, .2);
}

.layer-one {
    top: 55px;
    width: 150px;
    height: 170px;
    z-index: 1;
}

.layer-two {
    top: 105px;
    width: 245px;
    height: 205px;
    z-index: 2;
}

.layer-three {
    top: 165px;
    width: 315px;
    height: 220px;
    z-index: 3;
}

.layer-four {
    top: 230px;
    width: 375px;
    height: 220px;
    z-index: 4;
}

.layer-five {
    top: 295px;
    width: 390px;
    height: 185px;
    z-index: 5;
    background: linear-gradient(100deg, #06452f, #0d7549 48%, #03432d);
}

.tree-star {
    position: absolute;
    z-index: 10;
    top: 7px;
    left: 50%;
    transform: translateX(-50%);
    color: #ffe28a;
    font-size: 57px;
    line-height: 1;
    text-shadow:
        0 0 8px #fff3b1,
        0 0 22px #ffcf52,
        0 0 45px rgba(255, 190, 53, .7);
    animation: star-glow 2.5s ease-in-out infinite alternate;
}

@keyframes star-glow {
    from {
        filter: brightness(.9);
        transform: translateX(-50%) scale(.96);
    }
    to {
        filter: brightness(1.3);
        transform: translateX(-50%) scale(1.06);
    }
}

.tree-trunk {
    position: absolute;
    z-index: 2;
    left: 50%;
    bottom: -28px;
    transform: translateX(-50%);
    width: 53px;
    height: 85px;
    border-radius: 5px 5px 12px 12px;
    background: linear-gradient(90deg, #4a2818, #98603b 48%, #492718);
}

.garland {
    position: absolute;
    z-index: 6;
    left: 50%;
    transform: translateX(-50%);
    border-bottom: 3px solid rgba(255, 218, 126, .9);
    border-radius: 0 0 50% 50%;
    filter: drop-shadow(0 0 5px rgba(255, 213, 106, .65));
}

.garland-one {
    top: 160px;
    width: 180px;
    height: 80px;
}

.garland-two {
    top: 250px;
    width: 290px;
    height: 95px;
}

.garland-three {
    top: 340px;
    width: 360px;
    height: 95px;
}

.tree-lights {
    position: absolute;
    z-index: 7;
    inset: 0;
    pointer-events: none;
}

.light {
    position: absolute;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #ffe7a0;
    box-shadow: 0 0 8px 3px rgba(255, 218, 116, .7);
    animation: light-blink 1.8s ease-in-out infinite alternate;
}

.light-1 {
    background: #ff9a9a;
    box-shadow: 0 0 9px 3px rgba(255, 80, 80, .7);
}

.light-2 {
    background: #8edcff;
    box-shadow: 0 0 9px 3px rgba(74, 190, 255, .7);
}

.light-3 {
    background: #fff3a5;
}

.light-4 {
    background: #b9ffba;
    box-shadow: 0 0 9px 3px rgba(100, 255, 140, .6);
}

@keyframes light-blink {
    from { opacity: .4; transform: scale(.75); }
    to { opacity: 1; transform: scale(1.25); }
}

.tree-decorations {
    position: absolute;
    z-index: 9;
    inset: 0;
}

.tree-ornament {
    position: absolute;
    transform: translate(-50%, -50%);
    font-size: 25px;
    line-height: 1;
    filter: drop-shadow(0 2px 3px rgba(0, 0, 0, .5));
    transition: transform .2s ease;
}

.tree-ornament:hover {
    z-index: 15;
    transform: translate(-50%, -50%) scale(1.4);
}

.my-ornament {
    cursor: pointer;
}

.remove-ornament {
    position: absolute;
    top: -12px;
    right: -13px;
    width: 18px;
    height: 18px;
    border: 1px solid rgba(255, 255, 255, .6);
    border-radius: 50%;
    background: #b83c45;
    color: white;
    font-size: 13px;
    line-height: 14px;
    opacity: 0;
    cursor: pointer;
    transition: opacity .2s;
}

.my-ornament:hover .remove-ornament {
    opacity: 1;
}

.tree-ground {
    position: absolute;
    bottom: 17px;
    width: 95%;
    height: 32px;
    border-radius: 50%;
    background: rgba(225, 246, 235, .13);
    filter: blur(13px);
}

.tree-gifts {
    position: absolute;
    z-index: 10;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: flex-end;
    gap: 12px;
}

.gift {
    position: relative;
    width: 55px;
    height: 43px;
    border-radius: 4px;
    box-shadow: 0 5px 12px rgba(0, 0, 0, .3);
}

.gift::before,
.gift::after {
    content: '';
    position: absolute;
    top: -13px;
    width: 18px;
    height: 13px;
    border: 4px solid currentColor;
    border-radius: 50% 50% 0 50%;
}

.gift::before {
    left: 7px;
    transform: rotate(25deg);
}

.gift::after {
    right: 7px;
    transform: rotate(65deg) scaleX(-1);
}

.gift-ribbon {
    position: absolute;
    left: 50%;
    top: 0;
    transform: translateX(-50%);
    width: 8px;
    height: 100%;
    background: rgba(255, 221, 143, .9);
}

.gift-red {
    color: #f7d88d;
    background: linear-gradient(120deg, #9e2737, #e34b55);
}

.gift-gold {
    color: #f8e6a9;
    width: 65px;
    height: 52px;
    background: linear-gradient(120deg, #ad772b, #edc46b);
}

.gift-blue {
    color: #c5e8e8;
    background: linear-gradient(120deg, #225b78, #3c9caa);
}

.tree-caption {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #c6d6c9;
    font-family: Georgia, serif;
    font-size: 13px;
    font-style: italic;
    text-align: center;
}

.tree-caption span:first-child,
.tree-caption span:last-child {
    color: var(--gold);
}

.decoration-panel {
    position: relative;
    padding: 25px;
    border: 1px solid rgba(240, 218, 164, .2);
    border-radius: 19px;
    background: linear-gradient(145deg, rgba(255, 255, 255, .09), rgba(255, 255, 255, .035));
    box-shadow: 0 20px 50px rgba(0, 0, 0, .18);
    backdrop-filter: blur(12px);
}

.panel-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.panel-icon {
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border: 1px solid rgba(248, 215, 123, .3);
    border-radius: 14px;
    background: rgba(248, 215, 123, .1);
    font-size: 25px;
}

.panel-heading h2 {
    margin: 0 0 5px;
    color: #fff1cd;
    font-family: Georgia, serif;
    font-size: 19px;
    font-weight: 400;
}

.panel-heading p {
    margin: 0;
    color: #a9beb1;
    font-size: 12px;
}

.panel-divider {
    height: 1px;
    margin: 22px 0;
    background: linear-gradient(90deg, transparent, rgba(248, 215, 123, .3), transparent);
}

.decoration-counter {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.counter-title,
.counter-subtitle {
    display: block;
}

.counter-title {
    color: #f5ead1;
    font-size: 13px;
    font-weight: 600;
}

.counter-subtitle {
    margin-top: 4px;
    color: #a6b8ad;
    font-size: 11px;
}

.counter-value strong {
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 29px;
    font-weight: 400;
}

.counter-value span {
    color: #9aab9e;
    font-size: 14px;
}

.counter-progress {
    height: 5px;
    margin-top: 14px;
    overflow: hidden;
    border-radius: 10px;
    background: rgba(255, 255, 255, .1);
}

.counter-progress span {
    display: block;
    height: 100%;
    border-radius: 10px;
    background: linear-gradient(90deg, #b78a3d, #ffe49a);
    transition: width .3s ease;
}

.picker-title {
    margin-bottom: 14px;
    color: #f5ead1;
    font-size: 13px;
    font-weight: 600;
}

.decoration-picker {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 9px;
}

.decoration-option {
    display: grid;
    place-items: center;
    aspect-ratio: 1;
    border: 1px solid rgba(255, 255, 255, .1);
    border-radius: 12px;
    background: rgba(255, 255, 255, .055);
    font-size: 25px;
    cursor: pointer;
    transition: .2s ease;
}

.decoration-option:hover {
    transform: translateY(-3px);
    background: rgba(255, 255, 255, .13);
}

.decoration-option.selected {
    border-color: var(--gold);
    background: rgba(248, 215, 123, .16);
    box-shadow: 0 0 15px rgba(248, 215, 123, .13);
}

.add-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 47px;
    margin-top: 21px;
    border: 1px solid rgba(255, 227, 159, .5);
    border-radius: 11px;
    background: linear-gradient(110deg, #9c7131, #d5a84e 55%, #b8893c);
    color: #fff9e8;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 5px 18px rgba(174, 126, 48, .2);
    transition: .2s ease;
}

.add-button:hover:not(:disabled) {
    transform: translateY(-2px);
    filter: brightness(1.12);
    box-shadow: 0 8px 24px rgba(174, 126, 48, .3);
}

.add-button:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.button-spinner {
    width: 15px;
    height: 15px;
    border: 2px solid rgba(255, 255, 255, .35);
    border-top-color: white;
    border-radius: 50%;
    animation: spin .7s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

.panel-hint {
    margin: 12px 0 0;
    color: #a9bcb0;
    font-size: 11px;
    line-height: 1.6;
    text-align: center;
}

.limit-hint {
    color: #e7cb8d;
}

.my-items-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #f5ead1;
    font-size: 13px;
    font-weight: 600;
}

.items-count {
    display: grid;
    place-items: center;
    width: 23px;
    height: 23px;
    border-radius: 50%;
    background: rgba(248, 215, 123, .15);
    color: var(--gold);
    font-size: 11px;
}

.my-items {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 13px;
}

.my-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 11px;
    border: 1px solid rgba(255, 255, 255, .08);
    border-radius: 10px;
    background: rgba(255, 255, 255, .045);
}

.my-item-emoji {
    font-size: 21px;
}

.my-item-name {
    flex: 1;
    color: #d7e0d9;
    font-size: 12px;
}

.my-item-remove {
    width: 25px;
    height: 25px;
    border: 0;
    border-radius: 7px;
    background: rgba(198, 62, 77, .15);
    color: #ff9b9f;
    font-size: 19px;
    cursor: pointer;
    transition: .2s;
}

.my-item-remove:hover {
    background: rgba(198, 62, 77, .35);
}

.empty-items {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px 0 5px;
    text-align: center;
}

.empty-items > span {
    font-size: 27px;
}

.empty-items p {
    margin: 9px 0 4px;
    color: #dce5dc;
    font-size: 12px;
}

.empty-items small {
    color: #93aa9c;
    font-size: 11px;
}

.christmas-footer {
    position: relative;
    z-index: 1;
    margin-top: 30px;
    text-align: center;
}

.footer-stars {
    color: var(--gold);
    font-size: 15px;
}

.christmas-footer p {
    margin: 10px 0 5px;
    color: #d5dfd5;
    font-family: Georgia, serif;
    font-size: 14px;
    font-style: italic;
}

.christmas-footer > span {
    color: #a8bcae;
    font-size: 11px;
    letter-spacing: 1px;
}

@media (max-width: 900px) {
    .christmas-content {
        grid-template-columns: minmax(0, 1fr);
        max-width: 600px;
        gap: 20px;
    }

    .decoration-panel {
        width: 100%;
    }

    .tree-scene {
        height: 550px;
    }
}

@media (max-width: 520px) {
    .christmas-page {
        padding: 25px 12px;
        border-radius: 12px;
    }

    .christmas-header {
        gap: 10px;
    }

    .header-decoration {
        font-size: 12px;
    }

    .header-overline {
        letter-spacing: 3px;
    }

    .tree-scene {
        height: 470px;
        transform: scale(.85);
        transform-origin: top center;
        margin-bottom: -65px;
    }

    .tree {
        width: 350px;
    }

    .tree-caption {
        font-size: 11px;
    }

    .decoration-panel {
        padding: 19px;
    }
}
</style>
