/* Vanilla interactions for the public site: loaders, carousels, cart, toasts, etc. */

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];

/* ---------- page loader + navigation progress ---------- */
const loader = $('#page-loader');
const hideLoader = () => loader && loader.classList.add('hide');
window.addEventListener('load', () => setTimeout(hideLoader, 250));
setTimeout(hideLoader, 4000); // never trap the visitor behind the loader

const bar = $('#nav-progress');
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
    if (a.target === '_blank' || a.hasAttribute('download') || a.dataset.noLoader !== undefined) return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || (url.pathname === location.pathname && url.search === location.search && url.hash)) return;
    if (!/^https?:$/.test(url.protocol)) return;
    bar && (bar.classList.remove('run'), void bar.offsetWidth, bar.classList.add('run'));
});
window.addEventListener('pageshow', (e) => {
    if (bar) bar.classList.remove('run');
    if (e.persisted) {
        hideLoader();
        $$('button[data-was-submitting]').forEach((b) => { b.disabled = false; b.querySelector('.spinner')?.remove(); delete b.dataset.wasSubmitting; });
    }
});

/* ---------- submit buttons show a spinner ---------- */
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!(form instanceof HTMLFormElement) || form.dataset.noSpin !== undefined || e.defaultPrevented) return;
    const btn = form.querySelector('button[type="submit"], button:not([type])');
    if (!btn || btn.disabled) return;
    setTimeout(() => {
        btn.dataset.wasSubmitting = '1';
        btn.disabled = true;
        btn.insertAdjacentHTML('afterbegin', '<span class="spinner"></span>');
    }, 0);
});

/* ---------- images: spinner until loaded, fallback on error ---------- */
const markLoaded = (wrap) => wrap.classList.add('is-loaded');
function prepImage(wrap) {
    if (wrap.dataset.imgReady) return;
    wrap.dataset.imgReady = '1';
    const img = wrap.querySelector('img');
    if (!img) return markLoaded(wrap);
    const fallback = img.dataset.fallback;
    let triedFallback = false;
    const ok = () => markLoaded(wrap);
    const fail = () => {
        if (fallback && !triedFallback) {
            triedFallback = true;
            img.src = fallback;
        } else {
            markLoaded(wrap);
        }
    };
    img.addEventListener('load', ok);
    img.addEventListener('error', fail);
    if (img.complete) img.naturalWidth > 0 ? ok() : fail();
}
const initImages = (root = document) => $$('.img-wrap', root).forEach(prepImage);
initImages();
new MutationObserver((muts) => muts.forEach((m) => m.addedNodes.forEach((n) => {
    if (n.nodeType === 1) { n.classList?.contains('img-wrap') && prepImage(n); initImages(n); }
}))).observe(document.body, { childList: true, subtree: true });

/* ---------- global safety net: any <img> that fails (incl. Vue-rendered) gets generated artwork ---------- */
document.addEventListener('error', (e) => {
    const img = e.target;
    if (!(img instanceof HTMLImageElement) || img.dataset.fbDone) return;
    img.dataset.fbDone = '1';
    const fb = img.dataset.fallback || document.documentElement.dataset.fallbackImg;
    if (fb) img.src = fb;
}, true);

/* ---------- toast ---------- */
export function toast(message, type = 'success') {
    let host = $('#toasts');
    if (!host) {
        host = document.createElement('div');
        host.id = 'toasts';
        host.className = 'fixed left-1/2 top-4 z-[120] flex w-[92vw] max-w-sm -translate-x-1/2 flex-col gap-2';
        document.body.appendChild(host);
    }
    const el = document.createElement('div');
    const color = type === 'error' ? 'border-rose-300 bg-rose-50 text-rose-800' : 'border-gold-300 bg-white text-ink-800';
    const icon = type === 'error' ? 'fa-circle-exclamation text-rose-500' : 'fa-circle-check text-gold-600';
    el.className = `flex items-start gap-3 rounded-xl border px-4 py-3 text-sm shadow-lift transition duration-300 ${color}`;
    el.style.cssText = 'opacity:0;transform:translateY(-8px)';
    el.innerHTML = `<i class="fa-solid ${icon} mt-0.5"></i><span class="flex-1"></span>`;
    el.querySelector('span').textContent = message;
    host.appendChild(el);
    requestAnimationFrame(() => { el.style.opacity = 1; el.style.transform = 'none'; });
    setTimeout(() => { el.style.opacity = 0; setTimeout(() => el.remove(), 300); }, 4200);
}
window.toast = toast;

/* ---------- mobile menu & accordions ---------- */
document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-toggle]');
    if (t) {
        const target = $(t.dataset.toggle);
        if (target) {
            target.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden', t.dataset.lock !== undefined && !target.classList.contains('hidden'));
            const focus = target.querySelector('[data-autofocus]');
            if (focus && !target.classList.contains('hidden')) setTimeout(() => focus.focus(), 50);
        }
    }
    const c = e.target.closest('[data-close]');
    if (c) {
        const target = $(c.dataset.close);
        target?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
    const acc = e.target.closest('[data-acc]');
    if (acc) {
        const panel = acc.nextElementSibling;
        panel.classList.toggle('hidden');
        acc.querySelector('.acc-chevron')?.classList.toggle('rotate-180');
    }
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') $$('[data-esc]').forEach((el) => { el.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); });
});

/* ---------- back to top ---------- */
const topBtn = $('#back-to-top');
if (topBtn) {
    const onScroll = () => {
        const show = window.scrollY > 500;
        topBtn.classList.toggle('opacity-0', !show);
        topBtn.classList.toggle('pointer-events-none', !show);
        topBtn.classList.toggle('translate-y-3', !show);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}
const header = $('#site-header');
if (header) {
    const onS = () => header.classList.toggle('shadow-card', window.scrollY > 10);
    window.addEventListener('scroll', onS, { passive: true });
    onS();
}

/* ---------- carousels ---------- */
$$('[data-carousel]').forEach((root) => {
    const track = $('.carousel-track', root);
    if (!track) return;
    const step = () => (track.firstElementChild?.getBoundingClientRect().width || 300) + 16;
    const go = (dir) => {
        const max = track.scrollWidth - track.clientWidth - 4;
        if (dir > 0 && track.scrollLeft >= max) track.scrollTo({ left: 0, behavior: 'smooth' });
        else if (dir < 0 && track.scrollLeft <= 4) track.scrollTo({ left: max, behavior: 'smooth' });
        else track.scrollBy({ left: dir * step(), behavior: 'smooth' });
    };
    $('[data-prev]', root)?.addEventListener('click', () => go(-1));
    $('[data-next]', root)?.addEventListener('click', () => go(1));
    const ms = parseInt(root.dataset.autoplay || '0', 10);
    if (ms) {
        let timer = setInterval(() => go(1), ms);
        const stop = () => clearInterval(timer);
        const start = () => { stop(); timer = setInterval(() => go(1), ms); };
        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('touchstart', stop, { passive: true });
        root.addEventListener('touchend', start, { passive: true });
    }
});

/* ---------- reveal on scroll ---------- */
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    }), { threshold: 0.12 });
    $$('.reveal').forEach((el) => io.observe(el));

    const counter = new IntersectionObserver((entries) => entries.forEach((en) => {
        if (!en.isIntersecting) return;
        counter.unobserve(en.target);
        const el = en.target, end = parseFloat(el.dataset.count), dec = parseInt(el.dataset.dec || '0', 10);
        const suffix = el.dataset.suffix || '', prefix = el.dataset.prefix || '';
        const t0 = performance.now(), dur = 1400;
        const tick = (t) => {
            const p = Math.min(1, (t - t0) / dur), eased = 1 - Math.pow(1 - p, 3);
            el.textContent = prefix + (end * eased).toLocaleString('en-ZA', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + suffix;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }), { threshold: 0.4 });
    $$('[data-count]').forEach((el) => counter.observe(el));
} else {
    $$('.reveal').forEach((el) => el.classList.add('in'));
}

/* ---------- cart ---------- */
const setCart = (n) => $$('[data-cart-count]').forEach((el) => { el.textContent = n; el.classList.toggle('hidden', !n); });
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-add-cart]');
    if (!btn) return;
    e.preventDefault();
    if (btn.disabled) return;
    const qtyInput = btn.dataset.qtyInput ? $(btn.dataset.qtyInput) : null;
    const original = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Adding';
    try {
        const res = await fetch(btn.dataset.url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json', 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: btn.dataset.addCart, qty: qtyInput ? parseInt(qtyInput.value || '1', 10) : 1 }),
        });
        const data = await res.json();
        if (data.ok) { setCart(data.count); toast(data.message); btn.innerHTML = '<i class="fa-solid fa-check"></i> Added'; }
        else { toast(data.message || 'Could not add to cart', 'error'); btn.innerHTML = original; }
    } catch (err) {
        toast('Network problem. Please try again.', 'error');
        btn.innerHTML = original;
    }
    setTimeout(() => { btn.disabled = false; btn.innerHTML = original; }, 1600);
});

/* quantity steppers */
document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-qty-step]');
    if (!b) return;
    const input = $(b.dataset.target);
    if (!input) return;
    const v = Math.max(parseInt(b.dataset.min || '1', 10), Math.min(99, (parseInt(input.value || '1', 10) || 1) + parseInt(b.dataset.qtyStep, 10)));
    input.value = v;
});

/* ---------- newsletter (AJAX) ---------- */
$$('form[data-subscribe]').forEach((form) => {
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        const label = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span>';
        try {
            const res = await fetch(form.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' }, body: new FormData(form) });
            const data = await res.json();
            if (res.ok) { toast(data.message); form.reset(); }
            else toast(Object.values(data.errors || {})[0]?.[0] || 'Please check your email address.', 'error');
        } catch { toast('Network problem. Please try again.', 'error'); }
        btn.disabled = false;
        btn.innerHTML = label;
    });
});

/* ---------- FAQ category filter ---------- */
$$('[data-faq-tabs]').forEach((root) => {
    const tabs = $$('[data-faq-tab]', root);
    const groups = $$('[data-faq-group]');
    tabs.forEach((tab) => tab.addEventListener('click', () => {
        tabs.forEach((t) => t.classList.remove('btn-gold') || t.classList.add('btn-outline'));
        tab.classList.remove('btn-outline'); tab.classList.add('btn-gold');
        const cat = tab.dataset.faqTab;
        groups.forEach((g) => g.classList.toggle('hidden', cat !== 'all' && g.dataset.faqGroup !== cat));
    }));
});
const faqSearch = $('[data-faq-search]');
if (faqSearch) {
    faqSearch.addEventListener('input', () => {
        const q = faqSearch.value.toLowerCase().trim();
        $$('details.faq').forEach((d) => d.classList.toggle('hidden', q.length > 1 && !d.textContent.toLowerCase().includes(q)));
    });
}

/* ---------- product thumbnails tabs (product page) ---------- */
$$('[data-tabs]').forEach((root) => {
    const btns = $$('[data-tab]', root), panels = $$('[data-panel]', root);
    btns.forEach((b) => b.addEventListener('click', () => {
        btns.forEach((x) => x.classList.remove('border-gold-500', 'text-ink-900'));
        b.classList.add('border-gold-500', 'text-ink-900');
        panels.forEach((p) => p.classList.toggle('hidden', p.dataset.panel !== b.dataset.tab));
    }));
});
