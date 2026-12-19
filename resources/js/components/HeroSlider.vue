<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from 'vue';

const props = defineProps({
    slides: { type: Array, required: true },
    interval: { type: Number, default: 7000 },
});

const current = ref(0);
const paused = ref(false);
const loaded = ref({});
const progressKey = ref(0);
let timer = null;
let startX = 0;

const total = computed(() => props.slides.length);
const pad = (n) => String(n).padStart(2, '0');

function go(i) {
    current.value = (i + total.value) % total.value;
    progressKey.value++;
    restart();
}
const next = () => go(current.value + 1);
const prev = () => go(current.value - 1);
function restart() {
    clearInterval(timer);
    timer = setInterval(() => { if (!paused.value) next(); }, props.interval);
}
function touchStart(e) { startX = e.changedTouches[0].clientX; }
function touchEnd(e) {
    const dx = e.changedTouches[0].clientX - startX;
    if (Math.abs(dx) > 50) dx < 0 ? next() : prev();
}
function onKey(e) {
    if (e.key === 'ArrowRight') next();
    if (e.key === 'ArrowLeft') prev();
}
onMounted(() => { restart(); window.addEventListener('keydown', onKey); });
onBeforeUnmount(() => { clearInterval(timer); window.removeEventListener('keydown', onKey); });
</script>

<template>
    <section
        class="dark-surface relative min-h-[500px] md:min-h-[540px]"
        aria-roledescription="carousel"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @touchstart.passive="touchStart"
        @touchend.passive="touchEnd"
    >
        <!-- backgrounds -->
        <div
            v-for="(s, i) in slides"
            :key="'bg' + i"
            class="absolute inset-0 transition-opacity duration-1000"
            :class="i === current ? 'opacity-100' : 'opacity-0'"
            :aria-hidden="i !== current"
        >
            <img
                :src="s.image"
                alt=""
                class="h-full w-full object-cover"
                :class="i === current ? 'hero-zoom' : ''"
                :loading="i === 0 ? 'eager' : 'lazy'"
                @load="loaded[i] = true"
                @error="loaded[i] = true"
            />
        </div>
        <div class="absolute inset-0 bg-gradient-to-r from-ink-950/95 via-ink-900/75 to-ink-900/25"></div>
        <div class="bg-grid absolute inset-0 opacity-60"></div>

        <!-- signal arcs motif from the logo -->
        <svg class="pointer-events-none absolute -right-16 -top-16 hidden h-[520px] w-[520px] md:block" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <path d="M40 20A120 120 0 0 1 180 160" stroke="#f5b301" stroke-width="3" stroke-linecap="round" class="arc a1" />
            <path d="M40 -4A144 144 0 0 1 204 160" stroke="#f5b301" stroke-width="4" stroke-linecap="round" class="arc a2" />
            <path d="M40 -28A168 168 0 0 1 228 160" stroke="#f5b301" stroke-width="5" stroke-linecap="round" class="arc a3" />
        </svg>

        <!-- first image spinner -->
        <div v-if="!loaded[0]" class="absolute inset-0 z-10 flex items-center justify-center bg-ink-900">
            <span class="img-spinner" style="position: static; transform: none"></span>
        </div>

        <!-- content -->
        <div class="wrap relative z-10 flex min-h-[500px] items-center py-12 md:min-h-[540px]">
            <div class="grid w-full items-center gap-10 md:grid-cols-12">
                <transition name="slide-fade" mode="out-in">
                    <div :key="current" class="md:col-span-7">
                        <span class="inline-flex items-center gap-2 rounded-full border border-gold-500/40 bg-gold-500/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[.18em] text-gold-300">
                            <i :class="slides[current].icon"></i>{{ slides[current].badge }}
                        </span>
                        <h1 class="mt-4 max-w-2xl text-[1.9rem] font-semibold leading-[1.15] text-white md:text-[2.7rem]">
                            {{ slides[current].title }}
                        </h1>
                        <p class="mt-4 max-w-xl text-[15px] leading-relaxed text-ink-200">
                            {{ slides[current].subtitle }}
                        </p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a v-if="slides[current].cta1.label" :href="slides[current].cta1.url" class="btn btn-gold btn-lg">
                                {{ slides[current].cta1.label }} <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>
                            <a v-if="slides[current].cta2.label" :href="slides[current].cta2.url" class="btn btn-ghost-light btn-lg">
                                {{ slides[current].cta2.label }}
                            </a>
                        </div>
                    </div>
                </transition>

                <div class="hidden justify-center md:col-span-5 md:flex">
                    <transition name="pop" mode="out-in">
                        <div :key="current" class="relative flex h-56 w-56 items-center justify-center">
                            <span class="glow-ring"></span>
                            <span class="glow-ring" style="animation-delay: 1.2s"></span>
                            <span class="absolute inset-4 rounded-full border border-white/10 bg-ink-900/60 backdrop-blur"></span>
                            <i :class="slides[current].icon" class="relative text-6xl text-gold-400 drop-shadow-[0_0_22px_rgba(245,179,1,.55)]"></i>
                        </div>
                    </transition>
                </div>
            </div>
        </div>

        <!-- controls -->
        <div class="absolute inset-x-0 bottom-0 z-20">
            <div class="wrap flex items-center justify-between gap-4 pb-6">
                <div class="flex items-center gap-2">
                    <button
                        v-for="(s, i) in slides"
                        :key="'d' + i"
                        :aria-label="'Go to slide ' + (i + 1)"
                        class="group relative h-1.5 overflow-hidden rounded-full bg-white/25 transition-all duration-300"
                        :class="i === current ? 'w-12' : 'w-5 hover:bg-white/50'"
                        @click="go(i)"
                    >
                        <span v-if="i === current" :key="progressKey" class="absolute inset-y-0 left-0 rounded-full bg-gold-500 hero-progress" :style="{ animationDuration: interval + 'ms', animationPlayState: paused ? 'paused' : 'running' }"></span>
                    </button>
                </div>
                <div class="flex items-center gap-3 text-xs text-ink-300">
                    <span class="font-mono tracking-widest"><b class="text-gold-400">{{ pad(current + 1) }}</b> / {{ pad(total) }}</span>
                    <button class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-gold-400 hover:text-gold-300" aria-label="Previous slide" @click="prev"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                    <button class="flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-white/5 text-white transition hover:border-gold-400 hover:text-gold-300" aria-label="Next slide" @click="next"><i class="fa-solid fa-chevron-right text-xs"></i></button>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero-zoom { animation: hero-zoom 12s ease-out forwards; }
@keyframes hero-zoom { from { transform: scale(1); } to { transform: scale(1.08); } }
.hero-progress { width: 0; animation-name: hero-fill; animation-timing-function: linear; animation-fill-mode: forwards; }
@keyframes hero-fill { to { width: 100%; } }
.arc { opacity: .35; animation: arc-pulse 2.4s ease-in-out infinite; }
.a2 { animation-delay: .3s; }
.a3 { animation-delay: .6s; }
@keyframes arc-pulse { 0%, 100% { opacity: .15; } 50% { opacity: .75; } }
.slide-fade-enter-active, .slide-fade-leave-active { transition: all .5s ease; }
.slide-fade-enter-from { opacity: 0; transform: translateY(24px); }
.slide-fade-leave-to { opacity: 0; transform: translateY(-16px); }
.pop-enter-active, .pop-leave-active { transition: all .5s ease; }
.pop-enter-from { opacity: 0; transform: scale(.8) rotate(-8deg); }
.pop-leave-to { opacity: 0; transform: scale(1.1); }
</style>
