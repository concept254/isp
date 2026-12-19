<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({ url: String, interval: { type: Number, default: 5000 } });
const d = ref(null);
const error = ref(false);
const canvas = ref(null);
const updated = ref('');
let chart = null;
let timer = null;

async function load() {
    try {
        const res = await fetch(props.url, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error('bad');
        d.value = await res.json();
        error.value = false;
        updated.value = new Date().toLocaleTimeString();
        draw();
    } catch (e) { error.value = true; }
}
function draw() {
    if (!canvas.value || !d.value) return;
    const s = d.value.series;
    if (!chart) {
        const ctx = canvas.value.getContext('2d');
        const g = ctx.createLinearGradient(0, 0, 0, 220);
        g.addColorStop(0, 'rgba(245,179,1,.35)');
        g.addColorStop(1, 'rgba(245,179,1,0)');
        chart = new Chart(ctx, {
            type: 'line',
            data: { labels: s.labels, datasets: [{ label: 'Page views / minute', data: s.data, borderColor: '#f5b301', backgroundColor: g, fill: true, tension: 0.35, pointRadius: 0, borderWidth: 2 }] },
            options: { responsive: true, maintainAspectRatio: false, animation: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { maxTicksLimit: 8, color: '#98a1b1' }, grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0, color: '#98a1b1' }, grid: { color: 'rgba(11,15,20,.06)' } } } },
        });
    } else {
        chart.data.labels = s.labels;
        chart.data.datasets[0].data = s.data;
        chart.update();
    }
}
onMounted(() => { load(); timer = setInterval(load, props.interval); });
onBeforeUnmount(() => { clearInterval(timer); chart?.destroy(); });
</script>

<template>
    <div>
        <div class="mb-4 flex items-center justify-between text-xs text-ink-400">
            <span class="inline-flex items-center gap-2">
                <span class="relative flex h-2.5 w-2.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span></span>
                Live · refreshes every {{ interval / 1000 }}s
            </span>
            <span v-if="error" class="text-rose-500">Connection lost, retrying...</span>
            <span v-else>Updated {{ updated }}</span>
        </div>

        <div v-if="!d" class="flex justify-center py-16"><span class="spinner text-gold-600" style="width: 28px; height: 28px"></span></div>

        <template v-else>
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div class="adm-stat"><div class="text-[11px] uppercase tracking-wider text-ink-400">Online now</div><div class="mt-1 font-display text-3xl font-semibold text-ink-900">{{ d.online }}</div><div class="text-xs text-ink-400">visitors in the last 5 minutes</div></div>
                <div class="adm-stat"><div class="text-[11px] uppercase tracking-wider text-ink-400">Views (5 min)</div><div class="mt-1 font-display text-3xl font-semibold text-ink-900">{{ d.views_5m }}</div></div>
                <div class="adm-stat"><div class="text-[11px] uppercase tracking-wider text-ink-400">Views today</div><div class="mt-1 font-display text-3xl font-semibold text-ink-900">{{ d.today }}</div><div class="text-xs text-ink-400">{{ d.today_unique }} unique visitors</div></div>
                <div class="adm-stat"><div class="text-[11px] uppercase tracking-wider text-ink-400">Needs attention</div><div class="mt-1 text-sm text-ink-700"><a href="/admin/orders?status=pending" class="block hover:text-gold-700"><b>{{ d.orders_pending }}</b> pending orders</a><a href="/admin/tickets?status=open" class="block hover:text-gold-700"><b>{{ d.tickets_open }}</b> open tickets</a></div></div>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-3">
                <div class="adm-card lg:col-span-2">
                    <div class="adm-card-h">Traffic, last 30 minutes</div>
                    <div class="h-56 p-4"><canvas ref="canvas"></canvas></div>
                </div>
                <div class="adm-card">
                    <div class="adm-card-h">Active sections (5 min)</div>
                    <table class="adm-table">
                        <tbody>
                            <tr v-for="s in d.sections" :key="s.section">
                                <td class="capitalize">{{ s.section }}</td>
                                <td class="text-right"><b>{{ s.visitors }}</b> <span class="text-ink-400">visitors</span></td>
                                <td class="text-right text-ink-400">{{ s.views }} views</td>
                            </tr>
                            <tr v-if="!d.sections.length"><td colspan="3" class="py-6 text-center text-ink-400">No activity in the last 5 minutes</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="adm-card mt-4">
                <div class="adm-card-h">Latest page views</div>
                <div class="overflow-x-auto">
                    <table class="adm-table">
                        <thead><tr><th>Time</th><th>Page</th><th>Section</th><th>Who</th><th>IP</th></tr></thead>
                        <tbody>
                            <tr v-for="(v, i) in d.recent" :key="i">
                                <td class="font-mono text-xs">{{ v.time }}</td>
                                <td class="max-w-xs truncate">{{ v.path }}</td>
                                <td class="capitalize">{{ v.section }}</td>
                                <td>{{ v.who }}</td>
                                <td class="font-mono text-xs text-ink-400">{{ v.ip }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </div>
</template>
