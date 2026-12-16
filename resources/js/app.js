/*
 * Entry point JavaScript (dibundel oleh Vite).
 * - Bootstrap 5 (navbar, offcanvas, dropdown, toast, tooltip)
 * - Keranjang (cart.js)
 * - Efek animasi (effects.js)
 * - Scene 3D React Three Fiber dimuat terpisah HANYA jika halaman punya [data-three]
 */
import 'bootstrap-icons/font/bootstrap-icons.css';
import * as bootstrap from 'bootstrap';
import { initCart, notify } from './cart.js';
import { initEffects } from './effects.js';
import { initPayment } from './payment.js';
import { initOrders } from './orders.js';
import { initCustomPackage } from './package.js';
import { initAltar } from './altar.js';
import { initChat, initReviewForm } from './chat.js';

window.bootstrap = bootstrap;

function hasWebGL() {
    try {
        const canvas = document.createElement('canvas');
        return !!(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
    } catch { return false; }
}

function initThree() {
    const targets = document.querySelectorAll('[data-three]');
    if (!targets.length) return;
    if (!hasWebGL()) {
        targets.forEach((t) => t.classList.add('no-webgl'));
        return;
    }
    // Dynamic import → three.js tidak ikut dimuat di halaman lain (lebih ringan).
    // Modul diunduh sekarang, tetapi baru dipasang setelah animasi preloader selesai.
    const introDone = window.__csIntroDone
        ? Promise.resolve()
        : new Promise((resolve) => document.addEventListener('cs:intro-done', resolve, { once: true }));
    Promise.all([import('./three/mount.jsx'), introDone]).then(([{ mountThree }]) => mountThree());
}

/* ---------- Perilaku kecil warisan versi lama ---------- */
function misc() {
    document.querySelectorAll('[data-print-order]').forEach((b) => b.addEventListener('click', () => window.print()));

    document.querySelector('[data-order-status-form]')?.addEventListener('submit', (event) => {
        const status = event.currentTarget.querySelector('[name="status"]').value;
        if (status === 'dibatalkan' && !window.confirm('Batalkan pesanan ini dan kembalikan stok? Tindakan ini tidak bisa dibatalkan.')) event.preventDefault();
    });

    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirmDelete || 'Hapus produk ini? Produk tidak akan tampil lagi di toko.';
            if (!window.confirm(message)) event.preventDefault();
        });
    });

    const orderForm = document.querySelector('[data-order-form]');
    orderForm?.addEventListener('submit', () => {
        const button = orderForm.querySelector('[type="submit"]');
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>MENYIMPAN PESANAN...';
    });
    window.addEventListener('pageshow', () => {
        const button = orderForm?.querySelector('[type="submit"]');
        if (button) { button.disabled = false; button.textContent = 'LANJUT KE PEMBAYARAN'; }
    });

    // Newsletter masih demo (tidak menyimpan email)
    document.querySelectorAll('[data-newsletter]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!form.reportValidity()) return;
            notify('Terima kasih! (Form demo: email belum benar-benar disimpan.)', 'bi-envelope-heart');
            form.reset();
        });
    });

    // Gambar produk rusak → placeholder
    document.querySelectorAll('[data-product-image-fallback]').forEach((image) => {
        const placeholder = () => {
            image.hidden = true;
            if (image.parentElement.querySelector('.product-image-placeholder')) return;
            const box = document.createElement('div');
            box.className = 'product-image-placeholder';
            box.innerHTML = '<i class="bi bi-image"></i><span>Gambar belum tersedia</span>';
            image.parentElement.append(box);
        };
        image.addEventListener('error', placeholder, { once: true });
        if (image.complete && !image.naturalWidth) placeholder();
    });

    // Preview gambar di form admin
    document.querySelectorAll('[data-image-preview-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const img = document.querySelector(input.dataset.imagePreviewInput);
            const file = input.files?.[0];
            if (img && file) { img.src = URL.createObjectURL(file); img.hidden = false; }
        });
    });

    // Jumlah produk (+/-) di halaman detail
    document.querySelectorAll('[data-qty-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById('product-quantity');
            if (!input) return;
            const next = Number(input.value || 1) + Number(btn.dataset.qtyStep);
            input.value = Math.min(Number(input.max), Math.max(1, next));
        });
    });

    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));
}

/* ---------- Filter, cari & urutkan katalog (di sisi browser) ---------- */
function catalog() {
    const root = document.querySelector('[data-catalog]');
    if (!root) return;
    const grid = root.querySelector('[data-catalog-grid]');
    const cards = [...root.querySelectorAll('[data-catalog-item]')];
    const chips = [...root.querySelectorAll('[data-filter-category]')];
    const aromaChips = [...root.querySelectorAll('[data-filter-aroma]')];
    const search = root.querySelector('[data-catalog-search]');
    const sort = root.querySelector('[data-catalog-sort]');
    const params = new URLSearchParams(window.location.search);
    let category = params.get('category') ?? '';
    let query = params.get('q') ?? '';
    let aroma = params.get('wangi') ?? '';
    if (search) search.value = query;

    const norm = (v) => String(v ?? '').toLocaleLowerCase('id-ID').trim();
    const aliases = { hio: ['hio', 'incense', 'dupa'], lilin: ['lilin'], kertas: ['kertas', 'kim cua'], aksesoris: ['aksesoris', 'rupang', 'altar', 'hiolo'], minyak: ['minyak'], paket: ['paket'] };

    function apply() {
        const keywords = aliases[norm(category)] ?? [norm(category)];
        let visible = 0;
        cards.forEach((wrap) => {
            const card = wrap.querySelector('[data-product-card]');
            const cat = norm(card.dataset.productCategory);
            const text = norm(`${card.dataset.productName} ${card.dataset.productCategory} ${card.querySelector('.product-card__description')?.textContent ?? ''}`);
            const show = (!category || keywords.some((k) => cat.includes(k))) && (!query || text.includes(norm(query)))
                && (!aroma || card.dataset.productAroma === aroma);
            wrap.classList.toggle('d-none', !show);
            if (show) visible += 1;
        });
        chips.forEach((chip) => chip.classList.toggle('active', norm(chip.dataset.filterCategory) === norm(category)));
        aromaChips.forEach((chip) => chip.classList.toggle('active', chip.dataset.filterAroma === aroma));
        root.querySelector('[data-catalog-summary]').textContent = `${visible} dari ${cards.length} produk ditampilkan`;
        root.querySelector('[data-catalog-empty]').hidden = visible > 0;
        root.querySelector('[data-empty-message]').textContent = cards.length ? 'Tidak ada produk yang cocok. Coba kata kunci atau kategori lain.' : 'Koleksi sedang diperbarui. Silakan kunjungi kembali nanti.';
        const url = new URL(window.location.href);
        query ? url.searchParams.set('q', query) : url.searchParams.delete('q');
        category ? url.searchParams.set('category', category) : url.searchParams.delete('category');
        aroma ? url.searchParams.set('wangi', aroma) : url.searchParams.delete('wangi');
        history.replaceState({}, '', url);
    }

    function applySort() {
        const mode = sort?.value ?? 'terbaru';
        const price = (w) => Number(w.querySelector('[data-product-card]').dataset.productPrice);
        const sold = (w) => Number(w.querySelector('[data-product-card]').dataset.productSold ?? 0);
        const sorted = [...cards].sort((a, b) => {
            if (mode === 'termurah') return price(a) - price(b);
            if (mode === 'termahal') return price(b) - price(a);
            if (mode === 'terlaris') return sold(b) - sold(a) || Number(a.dataset.order) - Number(b.dataset.order);
            return Number(a.dataset.order) - Number(b.dataset.order);
        });
        sorted.forEach((w) => grid.append(w));
    }

    chips.forEach((chip) => chip.addEventListener('click', () => {
        category = chip.dataset.filterCategory;
        if (norm(category) !== 'hio') aroma = '';
        apply();
    }));
    // Memilih wangi otomatis menampilkan kategori Hio & Dupa
    aromaChips.forEach((chip) => chip.addEventListener('click', () => {
        aroma = chip.dataset.filterAroma;
        if (aroma) category = 'hio';
        apply();
    }));
    search?.addEventListener('input', () => { query = search.value.trim(); apply(); });
    sort?.addEventListener('change', () => {
        applySort();
        const url = new URL(window.location.href);
        sort.value !== 'terbaru' ? url.searchParams.set('sort', sort.value) : url.searchParams.delete('sort');
        history.replaceState({}, '', url);
    });
    if (sort && params.get('sort') && [...sort.options].some((o) => o.value === params.get('sort'))) {
        sort.value = params.get('sort');
        applySort();
    }
    root.querySelector('[data-reset-filters]')?.addEventListener('click', () => {
        query = ''; category = ''; aroma = ''; if (search) search.value = '';
        apply();
    });
    apply();
}

function boot() {
    initCart();
    misc();
    catalog();
    initPayment();
    initOrders();
    initCustomPackage();
    initAltar();
    initChat();
    initReviewForm();
    initThree();
    initEffects();
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();
