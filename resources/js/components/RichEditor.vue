<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({ name: String, value: { type: String, default: '' } });
const html = ref(props.value || '');
const source = ref(false);
const area = ref(null);

const sync = () => { if (area.value) html.value = area.value.innerHTML; };
const cmd = (c, arg = null) => { area.value?.focus(); document.execCommand(c, false, arg); sync(); };
const block = (tag) => cmd('formatBlock', tag);
const link = () => {
    const url = prompt('Link address (https://...)');
    if (url) cmd('createLink', url);
};
const file = ref(null);
const busy = ref(false);
const pickImage = () => file.value?.click();
const upload = async (e) => {
    const f = e.target.files?.[0];
    if (!f) return;
    const alt = prompt('Describe the image (alt text, good for SEO and accessibility)', '') ?? '';
    const fd = new FormData();
    fd.append('image', f);
    busy.value = true;
    try {
        const res = await fetch('/admin/upload-image', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '', Accept: 'application/json' },
            body: fd,
        });
        if (!res.ok) throw new Error('Upload failed');
        const { url } = await res.json();
        const safe = alt.replace(/"/g, '&quot;');
        cmd('insertHTML', `<img src="${url}" alt="${safe}">`);
    } catch (err) {
        alert('Could not upload the image. Use a JPG, PNG, WebP or GIF under 5MB.');
    } finally {
        busy.value = false;
        e.target.value = '';
    }
};
const toggle = () => {
    if (!source.value) sync();
    source.value = !source.value;
    if (!source.value) setTimeout(() => { if (area.value) area.value.innerHTML = html.value; }, 0);
};
onMounted(() => { if (area.value) area.value.innerHTML = html.value; });
</script>

<template>
    <div class="rte">
        <div class="rte-bar">
            <button type="button" title="Bold" @click="cmd('bold')"><i class="fa-solid fa-bold"></i></button>
            <button type="button" title="Italic" @click="cmd('italic')"><i class="fa-solid fa-italic"></i></button>
            <button type="button" title="Heading" @click="block('h2')">H2</button>
            <button type="button" title="Subheading" @click="block('h3')">H3</button>
            <button type="button" title="Paragraph" @click="block('p')"><i class="fa-solid fa-paragraph"></i></button>
            <button type="button" title="Bullet list" @click="cmd('insertUnorderedList')"><i class="fa-solid fa-list-ul"></i></button>
            <button type="button" title="Numbered list" @click="cmd('insertOrderedList')"><i class="fa-solid fa-list-ol"></i></button>
            <button type="button" title="Quote" @click="block('blockquote')"><i class="fa-solid fa-quote-left"></i></button>
            <button type="button" title="Link" @click="link"><i class="fa-solid fa-link"></i></button>
            <button type="button" title="Insert image" :disabled="busy" @click="pickImage"><i class="fa-solid" :class="busy ? 'fa-spinner fa-spin' : 'fa-image'"></i></button>
            <button type="button" title="Clear formatting" @click="cmd('removeFormat')"><i class="fa-solid fa-eraser"></i></button>
            <button type="button" class="ml-auto" title="Edit HTML" @click="toggle"><i class="fa-solid fa-code"></i>&nbsp;HTML</button>
        </div>
        <input ref="file" type="file" accept="image/*" class="hidden" @change="upload" />
        <div v-show="!source" ref="area" class="rte-area prose-isp" contenteditable="true" @input="sync" @blur="sync"></div>
        <textarea v-if="source" v-model="html" class="rte-area w-full font-mono text-xs" rows="14"></textarea>
        <textarea hidden :name="name" :value="html"></textarea>
    </div>
</template>
