<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    action: { type: String, required: true },
    suggestUrl: { type: String, required: true },
    placeholder: { type: String, default: 'Search products, services, news...' },
    initial: { type: String, default: '' },
    autofocus: { type: Boolean, default: false },
});

const q = ref(props.initial);
const results = ref([]);
const open = ref(false);
const loading = ref(false);
const active = ref(-1);
const input = ref(null);
let timer = null;
let seq = 0;

watch(q, (val) => {
    clearTimeout(timer);
    active.value = -1;
    if (val.trim().length < 2) { results.value = []; loading.value = false; return; }
    loading.value = true;
    timer = setTimeout(async () => {
        const my = ++seq;
        try {
            const res = await fetch(`${props.suggestUrl}?q=${encodeURIComponent(val.trim())}`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            if (my === seq) { results.value = data; open.value = true; }
        } catch (e) { /* ignore */ }
        if (my === seq) loading.value = false;
    }, 220);
});

function move(d) {
    if (!results.value.length) return;
    active.value = (active.value + d + results.value.length) % results.value.length;
}
function submit(e) {
    if (active.value >= 0 && results.value[active.value]) {
        e.preventDefault();
        window.location.href = results.value[active.value].url;
    }
}
if (props.autofocus) setTimeout(() => input.value?.focus(), 80);
</script>

<template>
    <div class="relative w-full" @focusout="open = false" @focusin="open = results.length > 0">
        <form :action="action" method="get" class="relative" data-no-spin @submit="submit">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-ink-400"></i>
            <input
                ref="input"
                v-model="q"
                type="search"
                name="q"
                autocomplete="off"
                :placeholder="placeholder"
                class="input !rounded-xl !py-3 pl-11 pr-24"
                @keydown.down.prevent="move(1)"
                @keydown.up.prevent="move(-1)"
                @keydown.esc="open = false"
            />
            <span v-if="loading" class="spinner absolute right-24 top-1/2 -mt-2 text-gold-600"></span>
            <button type="submit" class="btn btn-gold btn-sm absolute right-1.5 top-1/2 -translate-y-1/2">Search</button>
        </form>

        <div v-if="open && results.length" class="absolute inset-x-0 top-full z-50 mt-2 max-h-96 overflow-y-auto rounded-2xl border border-ink-100 bg-white p-2 shadow-lift" @mousedown.prevent>
            <a
                v-for="(r, i) in results"
                :key="r.url"
                :href="r.url"
                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition"
                :class="i === active ? 'bg-gold-50' : 'hover:bg-ink-50'"
            >
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ink-900 text-gold-400"><i :class="r.icon"></i></span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate font-medium text-ink-900">{{ r.title }}</span>
                    <span class="text-[11px] text-ink-400">{{ r.type }}<template v-if="r.meta"> · {{ r.meta }}</template></span>
                </span>
                <i class="fa-solid fa-arrow-right text-xs text-ink-300"></i>
            </a>
            <a :href="action + '?q=' + encodeURIComponent(q)" class="mt-1 block rounded-xl bg-ink-50 px-3 py-2 text-center text-xs font-semibold text-ink-600 hover:text-gold-700">
                See all results for “{{ q }}”
            </a>
        </div>
        <div v-else-if="open && !loading && q.trim().length >= 2 && !results.length" class="absolute inset-x-0 top-full z-50 mt-2 rounded-2xl border border-ink-100 bg-white p-4 text-center text-sm text-ink-500 shadow-lift">
            No quick matches. Press Enter to search everything.
        </div>
    </div>
</template>
