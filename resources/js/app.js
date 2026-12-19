import { createApp } from 'vue';
import './site.js';
import HeroSlider from './components/HeroSlider.vue';
import NewsHero from './components/NewsHero.vue';
import SearchBox from './components/SearchBox.vue';
import GalleryGrid from './components/GalleryGrid.vue';

const registry = { HeroSlider, NewsHero, SearchBox, GalleryGrid };

document.querySelectorAll('[data-vue]').forEach((el) => {
    const comp = registry[el.dataset.vue];
    if (!comp) return;
    let props = {};
    try { props = JSON.parse(el.dataset.props || '{}'); } catch (e) { /* ignore */ }
    createApp(comp, props).mount(el);
});
