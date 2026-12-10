/*
 * Efek "mewah": preloader, smooth scroll, animasi masuk saat scroll,
 * judul terbelah per kata, parallax, kartu 3D tilt, tombol magnetik,
 * counter angka, countdown Imlek, dan cahaya kursor.
 */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

/* ---------- Preloader (sekali per sesi browser) ---------- */
function preloader() {
    const el = document.getElementById('preloader');
    if (!el) return Promise.resolve();
    let seen = false;
    try { seen = sessionStorage.getItem('cs-preloader') === '1'; sessionStorage.setItem('cs-preloader', '1'); } catch { /* */ }
    if (seen || reduceMotion) { el.remove(); return Promise.resolve(); }

    return new Promise((resolve) => {
        const finish = () => {
            gsap.timeline({ onComplete: () => { el.remove(); resolve(); } })
                .to(el.querySelector('.preloader__inner'), { scale: 0.92, autoAlpha: 0, duration: 0.45, ease: 'power2.in' })
                .to(el, { yPercent: -100, duration: 0.85, ease: 'expo.inOut' }, '-=0.1');
        };
        const minTime = new Promise((r) => setTimeout(r, 1500));
        const loaded = new Promise((r) => (document.readyState === 'complete' ? r() : window.addEventListener('load', r, { once: true })));
        Promise.race([Promise.all([minTime, loaded]), new Promise((r) => setTimeout(r, 3500))]).then(finish);
    });
}

/* ---------- Smooth scroll ---------- */
function smoothScroll() {
    if (reduceMotion) return null;
    const lenis = new Lenis({ duration: 1.15, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href*="#"]');
        if (!link) return;
        const url = new URL(link.href);
        if (url.pathname !== window.location.pathname || !url.hash || url.hash === '#') return;
        const target = document.querySelector(url.hash);
        if (!target) return;
        event.preventDefault();
        lenis.scrollTo(target, { offset: -90 });
        history.replaceState(null, '', url.hash);
    });

    // Hentikan smooth scroll saat offcanvas / modal Bootstrap terbuka
    document.addEventListener('show.bs.offcanvas', () => lenis.stop());
    document.addEventListener('hidden.bs.offcanvas', () => lenis.start());
    return lenis;
}

/* ---------- Judul terbelah per kata ---------- */
function splitWords(node) {
    if (node.dataset.splitDone) return node.querySelectorAll('.word > span');
    const walk = (parent) => {
        [...parent.childNodes].forEach((child) => {
            if (child.nodeType === Node.TEXT_NODE) {
                const frag = document.createDocumentFragment();
                child.textContent.split(/(\s+)/).forEach((part) => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) { frag.append(document.createTextNode(' ')); return; }
                    const outer = document.createElement('span');
                    outer.className = 'word';
                    const inner = document.createElement('span');
                    inner.textContent = part;
                    outer.append(inner);
                    frag.append(outer);
                });
                child.replaceWith(frag);
            } else if (child.nodeType === Node.ELEMENT_NODE && child.classList.contains('text-shimmer')) {
                // Teks bergradasi emas dianimasikan sebagai satu kesatuan agar efek kilau tidak rusak
                const outer = document.createElement('span');
                outer.className = 'word';
                const inner = document.createElement('span');
                child.replaceWith(outer);
                inner.append(child);
                outer.append(inner);
            } else if (child.nodeType === Node.ELEMENT_NODE && child.tagName !== 'BR') {
                walk(child);
            }
        });
    };
    walk(node);
    node.dataset.splitDone = '1';
    return node.querySelectorAll('.word > span');
}

function revealOnScroll() {
    const show = (els) => gsap.set(els, { autoAlpha: 1, clearProps: 'transform' });

    document.querySelectorAll('[data-split]').forEach((node) => {
        const words = splitWords(node);
        gsap.set(node, { autoAlpha: 1 });
        if (reduceMotion) return;
        gsap.from(words, {
            yPercent: 115, rotate: 4, duration: 1.1, ease: 'expo.out', stagger: 0.06,
            scrollTrigger: node.hasAttribute('data-split-now') ? undefined : { trigger: node, start: 'top 85%', once: true },
            delay: node.hasAttribute('data-split-now') ? 0.15 : 0,
        });
    });

    const presets = {
        up: { y: 60 }, down: { y: -60 }, left: { x: -70 }, right: { x: 70 }, zoom: { scale: 0.88 }, fade: {},
    };
    document.querySelectorAll('[data-reveal]').forEach((node) => {
        if (reduceMotion) return show(node);
        const from = presets[node.dataset.reveal] ?? presets.up;
        gsap.fromTo(node, { autoAlpha: 0, ...from }, {
            autoAlpha: 1, x: 0, y: 0, scale: 1, duration: 1.1, ease: 'power3.out', delay: Number(node.dataset.delay ?? 0),
            scrollTrigger: { trigger: node, start: 'top 88%', once: true },
        });
    });

    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        const items = group.children;
        if (reduceMotion) return show(items);
        gsap.fromTo(items, { autoAlpha: 0, y: 50 }, {
            autoAlpha: 1, y: 0, duration: 0.9, ease: 'power3.out', stagger: 0.12,
            scrollTrigger: { trigger: group, start: 'top 85%', once: true },
        });
    });

    if (reduceMotion) return;
    document.querySelectorAll('[data-parallax]').forEach((node) => {
        const amount = Number(node.dataset.parallax) || 0.15;
        gsap.fromTo(node, { yPercent: -amount * 50 }, {
            yPercent: amount * 50, ease: 'none',
            scrollTrigger: { trigger: node.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
        });
    });

    // Garis emas yang "menggambar" diri saat terlihat
    document.querySelectorAll('.gold-rule').forEach((line) => {
        gsap.fromTo(line, { scaleX: 0 }, { scaleX: 1, duration: 1.2, ease: 'expo.out', scrollTrigger: { trigger: line, start: 'top 90%', once: true } });
    });
}

/* ---------- Counter angka ---------- */
function counters() {
    document.querySelectorAll('[data-count-to]').forEach((node) => {
        const end = Number(node.dataset.countTo);
        const obj = { v: Number(node.dataset.countFrom ?? 0) };
        const fmt = (v) => (node.hasAttribute('data-count-plain') ? String(Math.round(v)) : Math.round(v).toLocaleString('id-ID'));
        if (reduceMotion) { node.textContent = fmt(end); return; }
        ScrollTrigger.create({
            trigger: node, start: 'top 90%', once: true,
            onEnter: () => gsap.to(obj, { v: end, duration: 2.2, ease: 'power2.out', onUpdate: () => { node.textContent = fmt(obj.v); } }),
        });
    });
}

/* ---------- Kartu 3D tilt + kilau ---------- */
function tilt() {
    if (!finePointer || reduceMotion) return;
    document.querySelectorAll('[data-tilt]').forEach((card) => {
        const max = Number(card.dataset.tilt) || 8;
        card.addEventListener('pointermove', (e) => {
            const r = card.getBoundingClientRect();
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            card.style.setProperty('--ry', `${(px - 0.5) * max * 2}deg`);
            card.style.setProperty('--rx', `${(0.5 - py) * max * 2}deg`);
            card.style.setProperty('--gx', `${px * 100}%`);
            card.style.setProperty('--gy', `${py * 100}%`);
            card.classList.add('is-tilting');
        });
        card.addEventListener('pointerleave', () => {
            card.classList.remove('is-tilting');
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
        });
    });
}

/* ---------- Tombol magnetik ---------- */
function magnetic() {
    if (!finePointer || reduceMotion) return;
    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        const strength = 0.3;
        btn.addEventListener('pointermove', (e) => {
            const r = btn.getBoundingClientRect();
            gsap.to(btn, { x: (e.clientX - r.left - r.width / 2) * strength, y: (e.clientY - r.top - r.height / 2) * strength, duration: 0.4, ease: 'power3.out' });
        });
        btn.addEventListener('pointerleave', () => gsap.to(btn, { x: 0, y: 0, duration: 0.7, ease: 'elastic.out(1, 0.4)' }));
    });
}

/* ---------- Cahaya kursor ---------- */
function cursorGlow() {
    if (!finePointer || reduceMotion) return;
    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    document.body.append(glow);
    const xTo = gsap.quickTo(glow, 'x', { duration: 0.6, ease: 'power3' });
    const yTo = gsap.quickTo(glow, 'y', { duration: 0.6, ease: 'power3' });
    window.addEventListener('pointermove', (e) => { xTo(e.clientX); yTo(e.clientY); });
}

/* ---------- Navbar & progress bar ---------- */
function navbar() {
    const nav = document.querySelector('.site-navbar');
    const bar = document.getElementById('scroll-progress');
    const update = () => {
        const y = window.scrollY;
        nav?.classList.toggle('is-scrolled', y > 40);
        if (bar) {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            bar.style.transform = `scaleX(${max > 0 ? y / max : 0})`;
        }
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
}

/* ---------- Countdown Imlek ---------- */
function countdown() {
    document.querySelectorAll('[data-countdown]').forEach((box) => {
        const target = new Date(box.dataset.countdown).getTime();
        const units = { days: 86400000, hours: 3600000, minutes: 60000, seconds: 1000 };
        const tick = () => {
            let diff = Math.max(0, target - Date.now());
            for (const [unit, ms] of Object.entries(units)) {
                const value = Math.floor(diff / ms);
                diff -= value * ms;
                const node = box.querySelector(`[data-unit="${unit}"]`);
                if (node && node.textContent !== String(value).padStart(2, '0')) {
                    node.textContent = String(value).padStart(2, '0');
                    if (unit === 'seconds' && !reduceMotion) gsap.fromTo(node, { yPercent: -30, autoAlpha: 0.3 }, { yPercent: 0, autoAlpha: 1, duration: 0.4 });
                }
            }
        };
        tick();
        setInterval(tick, 1000);
    });
}

/* ---------- Hero: animasi pembuka ---------- */
function heroIntro() {
    const hero = document.getElementById('hero');
    if (!hero || reduceMotion) return;
    gsap.from(hero.querySelectorAll('[data-hero-item]'), { autoAlpha: 0, y: 30, duration: 1, ease: 'power3.out', stagger: 0.12, delay: 0.5 });
    // Konten hero memudar saat discroll
    gsap.to(hero.querySelector('.hero__content'), {
        yPercent: -18, autoAlpha: 0.15, ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true },
    });
}

export async function initEffects() {
    document.documentElement.classList.add('fx-ready');
    navbar();
    await preloader();
    // Beri tahu modul 3D bahwa intro selesai (3D baru dipasang setelah preloader hilang)
    window.__csIntroDone = true;
    document.dispatchEvent(new Event('cs:intro-done'));
    smoothScroll();
    revealOnScroll();
    heroIntro();
    counters();
    tilt();
    magnetic();
    cursorGlow();
    countdown();
    // Hitung ulang posisi setelah semua gambar termuat
    window.addEventListener('load', () => ScrollTrigger.refresh());
}
