<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
    items: { type: Array, required: true },
    categories: { type: Array, default: () => [] },
});

const filter = ref('All');
const lightbox = ref(-1);
const loaded = ref({});

const shown = computed(() => (filter.value === 'All' ? props.items : props.items.filter((i) => i.category === filter.value)));
const current = computed(() => shown.value[lightbox.value]);

const open = (i) => { lightbox.value = i; document.body.classList.add('overflow-hidden'); };
const close = () => { lightbox.value = -1; document.body.classList.remove('overflow-hidden'); };
const step = (d) => { lightbox.value = (lightbox.value + d + shown.value.length) % shown.value.length; };
const onKey = (e) => {
    if (lightbox.value < 0) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') step(1);
    if (e.key === 'ArrowLeft') step(-1);
};
onMounted(() => window.addEventListener('keydown', onKey));
onBeforeUnmount(() => window.removeEventListener('keydown', onKey));
</script>

<template>
    <div>
        <div class="mb-8 flex flex-wrap justify-center gap-2">
            <button v-for="c in ['All', ...categories]" :key="c" class="btn btn-sm" :class="filter === c ? 'btn-gold' : 'btn-outline'" @click="filter = c">
                {{ c }}
            </button>
        </div>

        <TransitionGroup name="grid" tag="div" class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            <button
                v-for="(item, i) in shown"
                :key="item.id"
                class="group card card-hover relative aspect-[4/3] text-left"
                @click="open(i)"
            >
                <div class="img-wrap absolute inset-0" :class="loaded[item.id] ? 'is-loaded' : ''">
                    <span class="img-spinner"></span>
                    <img :src="item.image" :alt="item.title" loading="lazy" class="transition duration-700 group-hover:scale-110" @load="loaded[item.id] = true" @error="loaded[item.id] = true" />
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-ink-950/90 via-ink-900/20 to-transparent opacity-90"></div>
                <span class="absolute left-3 top-3 rounded-full bg-ink-900/70 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-300 backdrop-blur">{{ item.category }}</span>
                <span class="absolute inset-x-0 bottom-0 p-4">
                    <span class="block text-sm font-semibold text-white">{{ item.title }}</span>
                    <span class="mt-0.5 block text-xs text-ink-300 opacity-0 transition group-hover:opacity-100">Click to enlarge</span>
                </span>
                <span class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-gold-500 text-ink-900 opacity-0 transition group-hover:opacity-100"><i class="fa-solid fa-expand text-xs"></i></span>
            </button>
        </TransitionGroup>

        <!-- lightbox -->
        <Teleport to="body">
            <div v-if="current" class="fixed inset-0 z-[110] flex flex-col bg-ink-950/95 backdrop-blur" @click.self="close">
                <div class="flex items-center justify-between px-4 py-3 text-white">
                    <span class="text-sm text-ink-300">{{ lightbox + 1 }} / {{ shown.length }}</span>
                    <button class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 hover:bg-gold-500 hover:text-ink-900" aria-label="Close" @click="close"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="relative flex flex-1 items-center justify-center px-4 pb-4" @click.self="close">
                    <button class="absolute left-3 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-gold-500 hover:text-ink-900" aria-label="Previous" @click="step(-1)"><i class="fa-solid fa-chevron-left"></i></button>
                    <figure class="max-h-full w-full max-w-4xl">
                        <img :src="current.image" :alt="current.title" class="mx-auto max-h-[68vh] w-full rounded-2xl object-contain shadow-lift" />
                        <figcaption class="mt-4 text-center">
                            <span class="block text-lg font-semibold text-white">{{ current.title }}</span>
                            <span class="mt-1 block text-sm text-ink-300">{{ current.caption }}</span>
                        </figcaption>
                    </figure>
                    <button class="absolute right-3 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-gold-500 hover:text-ink-900" aria-label="Next" @click="step(1)"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<style scoped>
.grid-move, .grid-enter-active, .grid-leave-active { transition: all .4s ease; }
.grid-enter-from, .grid-leave-to { opacity: 0; transform: scale(.92); }
.grid-leave-active { position: absolute; }
</style>
