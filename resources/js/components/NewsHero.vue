<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({ posts: { type: Array, required: true }, interval: { type: Number, default: 6500 } });
const current = ref(0);
const paused = ref(false);
let timer = null;

const go = (i) => { current.value = (i + props.posts.length) % props.posts.length; };
onMounted(() => { timer = setInterval(() => { if (!paused.value) go(current.value + 1); }, props.interval); });
onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <section class="dark-surface" @mouseenter="paused = true" @mouseleave="paused = false">
        <div class="grid lg:grid-cols-12">
            <!-- main slide -->
            <div class="relative min-h-[420px] lg:col-span-8 lg:min-h-[480px]">
                <div v-for="(p, i) in posts" :key="p.url" class="absolute inset-0 transition-opacity duration-700" :class="i === current ? 'opacity-100' : 'pointer-events-none opacity-0'">
                    <img :src="p.image" alt="" class="h-full w-full object-cover" :loading="i === 0 ? 'eager' : 'lazy'" />
                    <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-900/60 to-ink-900/10"></div>
                    <div class="absolute inset-x-0 bottom-0 p-6 md:p-10">
                        <div class="flex flex-wrap items-center gap-3 text-xs text-ink-300">
                            <span class="badge badge-gold"><i :class="p.icon"></i> {{ p.category }}</span>
                            <span><i class="fa-regular fa-calendar mr-1"></i>{{ p.date }}</span>
                            <span><i class="fa-regular fa-clock mr-1"></i>{{ p.read }} min read</span>
                        </div>
                        <h2 class="mt-3 max-w-2xl text-xl font-semibold leading-snug text-white md:text-[1.7rem]">
                            <a :href="p.url" class="hover:text-gold-300">{{ p.title }}</a>
                        </h2>
                        <p class="mt-2 hidden max-w-xl text-sm text-ink-200 md:block">{{ p.excerpt }}</p>
                        <a :href="p.url" class="btn btn-gold mt-5">Read article <i class="fa-solid fa-arrow-right text-xs"></i></a>
                    </div>
                </div>
            </div>

            <!-- thumbnails -->
            <div class="flex flex-col divide-y divide-white/10 border-t border-white/10 bg-ink-900 lg:col-span-4 lg:border-l lg:border-t-0">
                <button
                    v-for="(p, i) in posts"
                    :key="'t' + p.url"
                    class="group relative flex flex-1 items-center gap-3 px-5 py-3 text-left transition hover:bg-white/5"
                    :class="i === current ? 'bg-white/5' : ''"
                    @click="go(i)"
                >
                    <span class="absolute inset-y-0 left-0 w-0.5 bg-gold-500 transition-opacity" :class="i === current ? 'opacity-100' : 'opacity-0'"></span>
                    <span class="font-mono text-xs" :class="i === current ? 'text-gold-400' : 'text-ink-500'">{{ String(i + 1).padStart(2, '0') }}</span>
                    <span class="line-clamp-2 text-[13px] font-medium leading-snug" :class="i === current ? 'text-white' : 'text-ink-300 group-hover:text-white'">{{ p.title }}</span>
                </button>
            </div>
        </div>
    </section>
</template>
