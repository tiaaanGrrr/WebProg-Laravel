/*
 * Keranjang belanja di browser (localStorage).
 * Harga & stok final tetap diperiksa ulang oleh Laravel saat checkout.
 * Diadaptasi dari cahaya.js versi sebelumnya, kini memakai Offcanvas & Toast Bootstrap.
 */
import { Offcanvas, Toast } from 'bootstrap';

const storageKey = 'cahaya-sembahyang-cart-v1';
const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
let storageAvailable = true;
let cart = [];

const $ = (selector, root = document) => root.querySelector(selector);

const imageUrl = (value) => {
    try {
        const url = new URL(value, window.location.href);
        return ['http:', 'https:'].includes(url.protocol) ? url.href : '';
    } catch { return ''; }
};

export function notify(message, icon = 'bi-check2-circle') {
    const el = document.getElementById('site-toast');
    if (!el) return;
    $('.toast-body', el).innerHTML = '';
    const i = document.createElement('i');
    i.className = `bi ${icon} me-2 text-gold`;
    $('.toast-body', el).append(i, document.createTextNode(message));
    Toast.getOrCreateInstance(el, { delay: 3800 }).show();
}

function readCart() {
    try {
        const value = JSON.parse(localStorage.getItem(storageKey) ?? '[]');
        if (!Array.isArray(value)) return [];
        const seen = new Set();
        return value.slice(0, 100).filter((item) => {
            if (!item || typeof item.id !== 'string' || seen.has(item.id)) return false;
            if (!/^[a-zA-Z0-9_-]{1,100}$/.test(item.id)) return false;
            if (typeof item.name !== 'string' || !item.name.trim()) return false;
            if (!Number.isFinite(item.price) || item.price < 0 || item.price > 1e12) return false;
            if (!Number.isInteger(item.quantity) || item.quantity < 1 || item.quantity > 99) return false;
            seen.add(item.id);
            return true;
        }).map((item) => ({
            id: item.id,
            name: item.name.slice(0, 240),
            price: item.price,
            image: imageUrl(item.image),
            quantity: item.quantity,
            maxQuantity: Math.max(item.quantity, Math.min(99, Number(item.maxQuantity) || 99)),
        }));
    } catch {
        storageAvailable = false;
        return [];
    }
}

function saveCart() {
    try { localStorage.setItem(storageKey, JSON.stringify(cart)); } catch { storageAvailable = false; }
    renderCart();
}

function el(tag, className, text) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined) node.textContent = text;
    return node;
}

function renderCart() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.querySelectorAll('[data-cart-count]').forEach((node) => {
        node.textContent = count;
        node.classList.toggle('d-none', count === 0);
    });
    document.querySelectorAll('[data-checkout-button]').forEach((b) => { b.disabled = cart.length === 0; });
    document.querySelectorAll('[data-open-cart]').forEach((n) => n.setAttribute('aria-label', `Buka keranjang, ${count} barang`));

    const list = document.getElementById('cart-items');
    if (!list) return;
    list.replaceChildren();
    document.getElementById('cart-empty').hidden = cart.length > 0;
    document.getElementById('cart-subtotal').textContent = rupiah.format(cart.reduce((s, i) => s + i.price * i.quantity, 0));

    cart.forEach((item) => {
        const row = el('article', 'cart-item d-flex gap-3 align-items-center');
        const img = el('img', 'cart-item__image rounded-3');
        img.alt = item.name; img.width = 72; img.height = 72;
        if (item.image) img.src = item.image; else img.hidden = true;
        img.addEventListener('error', () => { img.hidden = true; }, { once: true });

        const body = el('div', 'flex-grow-1 min-w-0');
        body.append(el('h3', 'h6 mb-1 text-truncate', item.name), el('p', 'small text-gold-dark fw-semibold mb-2', rupiah.format(item.price)));

        const controls = el('div', 'd-flex align-items-center gap-2');
        const group = el('div', 'btn-group btn-group-sm qty-group');
        for (const [action, icon, label] of [['decrease', 'bi-dash', 'Kurangi'], ['increase', 'bi-plus', 'Tambah']]) {
            const b = el('button', 'btn btn-outline-secondary');
            b.type = 'button';
            b.innerHTML = `<i class="bi ${icon}"></i>`;
            b.dataset.cartAction = action;
            b.dataset.cartId = item.id;
            b.setAttribute('aria-label', `${label} jumlah ${item.name}`);
            b.disabled = action === 'decrease' ? item.quantity <= 1 : item.quantity >= item.maxQuantity;
            if (action === 'increase') group.append(el('span', 'btn btn-light disabled px-3 fw-semibold', String(item.quantity)));
            group.append(b);
        }
        const remove = el('button', 'btn btn-link btn-sm text-danger text-decoration-none ms-auto');
        remove.type = 'button';
        remove.innerHTML = '<i class="bi bi-trash3"></i> Hapus';
        remove.dataset.cartAction = 'remove';
        remove.dataset.cartId = item.id;
        remove.setAttribute('aria-label', `Hapus ${item.name} dari keranjang`);
        controls.append(group, remove);
        body.append(controls);
        row.append(img, body);
        list.append(row);
    });
}

export function openCart() {
    const panel = document.getElementById('cart-panel');
    if (!panel) return;
    renderCart();
    Offcanvas.getOrCreateInstance(panel).show();
}

function flyToCart(source) {
    const target = $('[data-open-cart]');
    const img = source.closest('[data-product-card]')?.querySelector('img');
    if (!target || !img || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const from = img.getBoundingClientRect();
    const to = target.getBoundingClientRect();
    const ghost = img.cloneNode();
    Object.assign(ghost.style, {
        position: 'fixed', left: `${from.left}px`, top: `${from.top}px`, width: `${from.width}px`, height: `${from.height}px`,
        objectFit: 'cover', borderRadius: '16px', zIndex: 2000, pointerEvents: 'none', transition: 'all .8s cubic-bezier(.6,-0.2,.3,1)',
    });
    document.body.append(ghost);
    requestAnimationFrame(() => Object.assign(ghost.style, {
        left: `${to.left + to.width / 2 - 12}px`, top: `${to.top + to.height / 2 - 12}px`, width: '24px', height: '24px', opacity: '0.3', borderRadius: '50%',
    }));
    ghost.addEventListener('transitionend', () => { ghost.remove(); target.classList.add('bump'); setTimeout(() => target.classList.remove('bump'), 500); }, { once: true });
}

function addToCart(button) {
    const card = button.closest('[data-product-card]');
    if (!card || button.disabled) return;
    const price = Number(card.dataset.productPrice);
    const stock = card.dataset.productStock === undefined ? 99 : Number(card.dataset.productStock);
    if (!Number.isFinite(price) || price < 0 || !Number.isFinite(stock) || stock < 1) {
        notify('Produk belum bisa ditambahkan ke keranjang.', 'bi-exclamation-circle');
        return;
    }
    const maxQuantity = Math.min(99, Math.floor(stock));
    const qtyInput = card.querySelector('[data-product-quantity]');
    const quantity = Number(qtyInput?.value ?? 1);
    if (!Number.isInteger(quantity) || quantity < 1 || quantity > maxQuantity) {
        qtyInput?.reportValidity();
        notify(`Pilih jumlah antara 1 dan ${maxQuantity}.`, 'bi-exclamation-circle');
        return;
    }
    const existing = cart.find((item) => item.id === card.dataset.productId);
    if ((existing?.quantity ?? 0) + quantity > maxQuantity) {
        notify(`Sisa yang bisa ditambahkan: ${Math.max(0, maxQuantity - (existing?.quantity ?? 0))} unit.`, 'bi-exclamation-circle');
        return;
    }
    if (existing) {
        Object.assign(existing, { maxQuantity, price, name: card.dataset.productName, image: imageUrl(card.dataset.productImage) });
        existing.quantity += quantity;
    } else {
        cart.push({ id: card.dataset.productId, name: card.dataset.productName, price, image: imageUrl(card.dataset.productImage), quantity, maxQuantity });
    }
    saveCart();
    flyToCart(button);
    notify(storageAvailable ? `${card.dataset.productName} masuk keranjang.` : 'Produk ditambahkan, tetapi browser ini tidak menyimpan keranjang.');
    if (button.hasAttribute('data-buy-now')) setTimeout(openCart, 450);
}

/**
 * Tambah banyak produk sekaligus (dipakai Paket Custom & Simulasi Altar).
 * items: [{ productId, name, price, image, quantity, stock }]
 */
export function addItemsToCart(items) {
    let added = 0;
    items.forEach((entry) => {
        const id = `database-${entry.productId}`;
        const maxQuantity = Math.min(99, Math.floor(entry.stock ?? 99));
        const existing = cart.find((item) => item.id === id);
        const room = maxQuantity - (existing?.quantity ?? 0);
        const quantity = Math.min(entry.quantity, room);
        if (quantity < 1) return;
        if (existing) {
            Object.assign(existing, { maxQuantity, price: entry.price, name: entry.name, image: imageUrl(entry.image) });
            existing.quantity += quantity;
        } else {
            cart.push({ id, name: entry.name, price: entry.price, image: imageUrl(entry.image), quantity, maxQuantity });
        }
        added += quantity;
    });
    saveCart();
    return added;
}

export function initCart() {
    cart = readCart();

    // Setelah checkout berhasil: kurangi isi keranjang sesuai barang yang dibeli
    const receipt = $('[data-purchased-items]');
    if (receipt) {
        const marker = `cahaya-order-${receipt.dataset.orderReference}`;
        try {
            const purchased = JSON.parse(receipt.dataset.purchasedItems || '[]');
            if (purchased.length && !sessionStorage.getItem(marker)) {
                cart = cart.map((item) => {
                    const line = purchased.find((e) => item.id === `database-${e.product_id}`);
                    return line ? { ...item, quantity: item.quantity - line.quantity } : item;
                }).filter((item) => item.quantity > 0);
                saveCart();
                sessionStorage.setItem(marker, '1');
            }
        } catch { /* abaikan */ }
    }

    // Kirim isi keranjang ke Laravel sebagai input hidden
    const checkoutForm = $('[data-checkout-cart]');
    checkoutForm?.addEventListener('submit', (event) => {
        const inputs = $('[data-checkout-inputs]', checkoutForm);
        inputs.replaceChildren();
        if (!cart.length || cart.some((item) => !/^database-[1-9][0-9]*$/.test(item.id))) {
            event.preventDefault();
            notify('Hapus produk lama dan tambahkan produk dari katalog sebelum checkout.', 'bi-exclamation-circle');
            return;
        }
        cart.forEach((item, index) => {
            for (const [key, value] of [['product_id', item.id.slice(9)], ['quantity', item.quantity]]) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `items[${index}][${key}]`;
                input.value = value;
                inputs.append(input);
            }
        });
    });

    document.addEventListener('click', (event) => {
        const button = event.target.closest('button');
        if (!button) return;
        if (button.hasAttribute('data-open-cart')) openCart();
        if (button.hasAttribute('data-add-to-cart')) addToCart(button);
        if (button.dataset.demoMessage) notify(button.dataset.demoMessage, 'bi-info-circle');
        if (button.dataset.cartAction) {
            const { cartId: id, cartAction: action } = button.dataset;
            const item = cart.find((e) => e.id === id);
            if (!item) return;
            if (action === 'remove') cart = cart.filter((e) => e.id !== id);
            if (action === 'increase' && item.quantity < item.maxQuantity) item.quantity += 1;
            if (action === 'decrease' && item.quantity > 1) item.quantity -= 1;
            saveCart();
        }
    });

    window.addEventListener('storage', (event) => {
        if (event.key === storageKey || event.key === null) { cart = readCart(); renderCart(); }
    });
    renderCart();
}
