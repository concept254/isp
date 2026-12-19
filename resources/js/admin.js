import { createApp } from 'vue';
import Chart from 'chart.js/auto';
import RichEditor from './components/RichEditor.vue';
import LiveMonitor from './components/LiveMonitor.vue';

const registry = { RichEditor, LiveMonitor };
document.querySelectorAll('[data-vue]').forEach((el) => {
    const comp = registry[el.dataset.vue];
    if (!comp) return;
    let props = {};
    try { props = JSON.parse(el.dataset.props || '{}'); } catch (e) { /* ignore */ }
    createApp(comp, props).mount(el);
});

/* charts: <canvas data-chart='{"type":"line", ...chart.js config...}'> */
Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = '#6b7587';
document.querySelectorAll('canvas[data-chart]').forEach((c) => {
    try { new Chart(c.getContext('2d'), JSON.parse(c.dataset.chart)); } catch (e) { /* ignore */ }
});

/* sidebar toggle */
document.addEventListener('click', (e) => {
    if (e.target.closest('[data-side-toggle]')) document.getElementById('adm-side')?.classList.toggle('open');
});

/* confirm destructive actions */
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
});

/* image upload preview */
document.addEventListener('change', (e) => {
    const input = e.target.closest('input[type="file"][data-preview]');
    if (!input || !input.files[0]) return;
    const img = document.querySelector(input.dataset.preview);
    if (img) { img.src = URL.createObjectURL(input.files[0]); img.classList.remove('hidden'); }
});
