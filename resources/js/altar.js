/*
 * Panel pilihan Simulasi Altar: mengirim pilihan ke scene 3D (AltarScene.jsx) dan menghitung harga paket.
 */
import { addItemsToCart, notify, openCart } from './cart.js';
import { packagePricing, readPackageData, rupiah } from './package.js';

const PRESETS = {
    harian: { meja: 'hitam', hiolo: 'keramik', hio: 'cendana', lilin: 'teratai', persembahan: ['cangkir'] },
    imlek: { meja: 'merah', hiolo: 'kuningan', hio: 'gaharu', lilin: 'naga', persembahan: ['piring-kuningan', 'cangkir'], kertas: 'emas', minyak: 'pelita' },
    kosong: {},
};

export function initAltar() {
    const root = document.querySelector('[data-altar]');
    const data = readPackageData('altar-data');
    if (!root || !data) return;
    const form = root.querySelector('[data-altar-form]');
    form.addEventListener('submit', (e) => e.preventDefault());

    const inputs = (slot) => [...form.querySelectorAll(`[data-altar-slot="${slot}"] input`)];

    function chosen() {
        return [...form.querySelectorAll('input:checked')].filter((i) => i.value).map((i) => data.byId.get(Number(i.value))).filter(Boolean);
    }

    function applyPreset(name) {
        const preset = PRESETS[name] ?? {};
        data.groups.forEach((group) => {
            const wanted = [preset[group.key] ?? []].flat();
            const ids = wanted.map((visual) => group.products.find((p) => p.visual === visual)?.id).filter(Boolean);
            inputs(group.key).forEach((input) => { input.checked = input.value === '' ? ids.length === 0 : ids.includes(Number(input.value)); });
        });
        update();
    }

    function update() {
        const items = chosen();
        const sel = { persembahan: [] };
        items.forEach(({ product, group }) => {
            if (group.key === 'persembahan') sel.persembahan.push(product.visual);
            else sel[group.key] = product.visual;
        });
        window.__altarSelection = sel;
        window.dispatchEvent(new CustomEvent('altar:update', { detail: sel }));

        const price = packagePricing(items.map(({ product, group }) => ({ product, need: group.key, quantity: 1 })), data.config);
        root.querySelector('[data-altar-count]').textContent = items.length;
        root.querySelector('[data-altar-subtotal]').textContent = rupiah(price.subtotal);
        root.querySelector('[data-altar-total]').textContent = rupiah(price.total);
        const note = root.querySelector('[data-altar-note]');
        if (!items.length) note.textContent = 'Pilih perlengkapan untuk melihat penataannya.';
        else if (price.percent) note.innerHTML = `<i class="bi bi-gift me-1 text-success"></i>Hemat <strong>${rupiah(price.discount)}</strong> (${price.percent}%) jika dibeli sebagai Paket Custom.`;
        else note.textContent = `Pilih minimal ${price.minTier} jenis perlengkapan berbeda untuk harga paket.`;

        const link = root.querySelector('[data-altar-package]');
        link.href = `${data.packageUrl}?isi=${items.map(({ product }) => `${product.id}:1`).join(',')}`;
        link.classList.toggle('disabled', !items.length);
        root.querySelector('[data-altar-cart]').disabled = !items.length;
    }

    form.addEventListener('change', update);
    root.querySelectorAll('[data-altar-preset]').forEach((b) => b.addEventListener('click', () => applyPreset(b.dataset.altarPreset)));

    const rotate = root.querySelector('[data-altar-rotate]');
    rotate.addEventListener('click', () => {
        const on = rotate.getAttribute('aria-pressed') !== 'true';
        rotate.setAttribute('aria-pressed', String(on));
        rotate.classList.toggle('active', on);
        window.dispatchEvent(new CustomEvent('altar:autorotate', { detail: on }));
    });
    root.querySelector('[data-altar-reset]').addEventListener('click', () => window.dispatchEvent(new Event('altar:reset')));
    root.querySelector('[data-altar-snapshot]').addEventListener('click', () => {
        if (!root.querySelector('.altar-stage canvas')) { notify('Tampilan 3D belum siap.', 'bi-exclamation-circle'); return; }
        window.dispatchEvent(new Event('altar:snapshot'));
    });
    root.querySelector('[data-altar-cart]').addEventListener('click', () => {
        const added = addItemsToCart(chosen().map(({ product }) => ({ productId: product.id, name: product.name, price: product.price, image: product.image, quantity: 1, stock: product.stock })));
        if (added) { notify(`${added} barang masuk keranjang dengan harga satuan.`); setTimeout(openCart, 300); }
    });

    // Pilihan awal: dari link (?pilih=1,5,9) atau contoh "Altar Imlek Lengkap"
    const fromLink = String(data.pilih ?? '').split(',').map(Number).filter((id) => data.byId.has(id));
    if (fromLink.length) {
        form.querySelectorAll('input').forEach((input) => { input.checked = input.value === '' ? false : fromLink.includes(Number(input.value)); });
        data.groups.forEach((group) => {
            const none = inputs(group.key).find((i) => i.value === '');
            if (none && !inputs(group.key).some((i) => i.checked)) none.checked = true;
        });
        update();
    } else {
        applyPreset('imlek');
    }
}
