/*
 * Paket Custom: hitung total, diskon bertingkat, dan rekomendasi perlengkapan yang belum dipilih.
 * Aturan diskon sama persis dengan App\Support\CustomPackage (server tetap menghitung ulang saat checkout).
 */
import { addItemsToCart, notify, openCart } from './cart.js';

export const rupiah = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

/** lines: [{ product, need, quantity }] */
export function packagePricing(lines, config) {
    const subtotal = lines.reduce((sum, l) => sum + l.product.price * l.quantity, 0);
    const needs = [...new Set(lines.filter((l) => l.quantity > 0).map((l) => l.need))];
    const tiers = Object.entries(config.tiers).map(([min, pct]) => [Number(min), Number(pct)]).sort((a, b) => a[0] - b[0]);
    let percent = 0;
    tiers.forEach(([min, pct]) => { if (needs.length >= min) percent = pct; });
    const discount = Math.floor(Math.floor((subtotal * percent) / 100) / 100) * 100;
    const next = tiers.find(([min]) => needs.length < min) ?? null;
    return { subtotal, needs, percent, discount, total: subtotal - discount, next, minTier: tiers[0]?.[0] ?? 3 };
}

export function readPackageData(id = 'pkg-data') {
    const node = document.getElementById(id);
    if (!node) return null;
    const data = JSON.parse(node.textContent);
    data.byId = new Map();
    data.groups.forEach((group) => group.products.forEach((product) => data.byId.set(product.id, { product, group })));
    return data;
}

export function initCustomPackage() {
    const root = document.querySelector('[data-custom-package]');
    const data = readPackageData();
    if (!root || !data) return;

    const qty = new Map();
    Object.entries(data.prefill || {}).forEach(([id, q]) => {
        const entry = data.byId.get(Number(id));
        if (entry) qty.set(entry.product.id, Math.min(Number(q), entry.product.stock));
    });

    const $ = (sel) => root.querySelector(sel);
    const lines = () => [...qty.entries()].filter(([, q]) => q > 0).map(([id, quantity]) => {
        const { product, group } = data.byId.get(id);
        return { product, need: group.key, quantity };
    });

    function setQty(id, value) {
        const { product } = data.byId.get(id);
        const total = lines().reduce((s, l) => s + (l.product.id === id ? 0 : 1), 0);
        if (value > 0 && !qty.get(id) && total >= data.config.maxItems) {
            notify(`Maksimal ${data.config.maxItems} jenis produk dalam satu paket.`, 'bi-exclamation-circle');
            return;
        }
        qty.set(id, Math.max(0, Math.min(product.stock, value)));
        render();
    }

    function render() {
        const current = lines();
        const price = packagePricing(current, data.config);

        root.querySelectorAll('[data-pkg-option]').forEach((card) => {
            const id = Number(card.dataset.pkgOption);
            const q = qty.get(id) ?? 0;
            const { product } = data.byId.get(id);
            card.classList.toggle('is-selected', q > 0);
            card.querySelector('[data-pkg-qty]').textContent = q;
            card.querySelector('[data-pkg-dec]').disabled = q < 1;
            card.querySelector('[data-pkg-inc]').disabled = q >= product.stock;
        });
        root.querySelectorAll('[data-pkg-group]').forEach((section) => {
            section.querySelector('[data-pkg-done]')?.classList.toggle('d-none', !price.needs.includes(section.dataset.pkgGroup));
        });
        root.querySelectorAll('[data-pkg-step]').forEach((step) => {
            step.classList.toggle('is-done', Number(step.dataset.pkgStep) <= price.needs.length);
        });

        const list = $('[data-pkg-lines]');
        list.replaceChildren(...current.map((l) => {
            const li = document.createElement('li');
            li.className = 'd-flex justify-content-between gap-2 small py-1';
            const name = document.createElement('span');
            name.className = 'text-truncate';
            name.textContent = `${l.quantity}× ${l.product.name}`;
            const amount = document.createElement('span');
            amount.className = 'text-nowrap';
            amount.textContent = rupiah(l.product.price * l.quantity);
            li.append(name, amount);
            return li;
        }));
        $('[data-pkg-empty]').hidden = current.length > 0;
        $('[data-pkg-subtotal]').textContent = rupiah(price.subtotal);
        $('[data-pkg-discount]').textContent = `−${rupiah(price.discount)}`;
        $('[data-pkg-discount-label]').textContent = price.percent ? `Diskon paket ${price.percent}% (${price.needs.length} kebutuhan)` : 'Diskon paket';
        $('[data-pkg-total]').textContent = rupiah(price.total);

        const next = $('[data-pkg-next]');
        if (!current.length) next.textContent = '';
        else if (price.next) {
            const missing = price.next[0] - price.needs.length;
            next.innerHTML = `<i class="bi bi-arrow-up-circle me-1"></i>Tambah <strong>${missing} kebutuhan</strong> lagi untuk hemat <strong>${price.next[1]}%</strong>.`;
        } else next.innerHTML = '<i class="bi bi-patch-check-fill me-1 text-success"></i>Diskon paket maksimal tercapai!';

        // Rekomendasi: kebutuhan utama yang belum ada dulu, lalu pelengkap (maks. 3)
        const missingGroups = data.groups.filter((g) => !price.needs.includes(g.key) && g.recommended)
            .sort((a, b) => Number(b.wajib) - Number(a.wajib)).slice(0, 3);
        const recos = $('[data-pkg-recos]');
        recos.hidden = !current.length || !missingGroups.length;
        $('[data-pkg-reco-list]').replaceChildren(...missingGroups.map((g) => {
            const { product } = data.byId.get(g.recommended);
            const li = document.createElement('li');
            li.className = 'pkg-reco';
            li.innerHTML = `<img src="" alt="" width="44" height="44"><div class="flex-grow-1 min-w-0"><span class="pkg-reco__need"></span><strong class="d-block text-truncate"></strong><small></small></div><button type="button" class="btn btn-sm btn-outline-primary rounded-circle pkg-reco__add"><i class="bi bi-plus-lg"></i></button>`;
            li.querySelector('img').src = product.image;
            li.querySelector('.pkg-reco__need').textContent = `Belum ada ${g.label}${g.wajib ? ' · utama' : ''}`;
            li.querySelector('strong').textContent = product.name;
            li.querySelector('small').textContent = rupiah(product.price) + (product.sold ? ` · ${product.sold} terjual` : '');
            li.querySelector('button').setAttribute('aria-label', `Tambah ${product.name} ke paket`);
            li.querySelector('button').addEventListener('click', () => setQty(product.id, (qty.get(product.id) ?? 0) + 1));
            return li;
        }));

        const buy = $('[data-pkg-buy]');
        buy.disabled = price.percent === 0;
        $('[data-pkg-save]').textContent = price.percent ? `· hemat ${rupiah(price.discount)}` : `(min. ${price.minTier} kebutuhan)`;
        $('[data-pkg-cart]').disabled = !current.length;
        $('[data-pkg-altar]').href = `${data.altarUrl}?pilih=${current.map((l) => l.product.id).join(',')}`;

        const bar = root.querySelector('[data-pkg-mobilebar]');
        bar.hidden = !current.length;
        root.querySelector('[data-pkg-mobile-total]').textContent = rupiah(price.total);
        root.querySelector('[data-pkg-mobile-note]').textContent = price.percent ? `Harga paket · hemat ${price.percent}%` : 'Total harga satuan';
    }

    root.addEventListener('click', (event) => {
        const card = event.target.closest('[data-pkg-option]');
        if (!card) return;
        const id = Number(card.dataset.pkgOption);
        if (event.target.closest('[data-pkg-inc]')) setQty(id, (qty.get(id) ?? 0) + 1);
        if (event.target.closest('[data-pkg-dec]')) setQty(id, (qty.get(id) ?? 0) - 1);
    });

    $('[data-pkg-form]').addEventListener('submit', (event) => {
        const current = lines();
        if (packagePricing(current, data.config).percent === 0) { event.preventDefault(); return; }
        const box = $('[data-pkg-inputs]');
        box.replaceChildren();
        current.forEach((l, i) => {
            for (const [key, value] of [['product_id', l.product.id], ['quantity', l.quantity]]) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `items[${i}][${key}]`;
                input.value = value;
                box.append(input);
            }
        });
    });

    $('[data-pkg-cart]').addEventListener('click', () => {
        const added = addItemsToCart(lines().map((l) => ({ productId: l.product.id, name: l.product.name, price: l.product.price, image: l.product.image, quantity: l.quantity, stock: l.product.stock })));
        if (added) { notify(`${added} barang masuk keranjang dengan harga satuan.`); setTimeout(openCart, 300); }
        else notify('Jumlah di keranjang sudah maksimal untuk produk ini.', 'bi-exclamation-circle');
    });

    render();
}
