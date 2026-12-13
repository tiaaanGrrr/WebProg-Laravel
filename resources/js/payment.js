/*
 * Halaman pembayaran QR (simulasi).
 * Status pesanan dicek berkala ke Laravel. Begitu lunas (dari HP maupun tombol simulasi),
 * tampilan berubah sendiri lalu pindah ke rincian pesanan.
 */
import { notify } from './cart.js';

const POLL_MS = 2000;
const REDIRECT_MS = 3000;

export function initPayment() {
    const root = document.querySelector('[data-payment]');
    if (!root) return;
    const message = root.querySelector('[data-payment-message]');
    const form = root.querySelector('[data-payment-simulate]');
    const button = form.querySelector('[type="submit"]');
    let finished = false;
    let timer;

    function finish({ paid, redirect }) {
        finished = true;
        if (!paid) { window.location.assign(redirect); return; } // mis. dibatalkan admin
        const done = root.querySelector('[data-payment-done]');
        root.querySelector('[data-payment-waiting]').hidden = true;
        done.hidden = false;
        done.focus({ preventScroll: true });
        root.scrollIntoView({ block: 'center', behavior: 'smooth' });
        setTimeout(() => window.location.assign(redirect), REDIRECT_MS);
    }

    async function check() {
        clearTimeout(timer);
        if (finished) return;
        try {
            const response = await fetch(root.dataset.statusUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (response.status === 401) { window.location.reload(); return; } // sesi habis → halaman login
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            const status = await response.json();
            if (finished) return;
            if (status.redirect) { finish(status); return; }
            message.textContent = 'Menunggu pembayaran…';
        } catch {
            message.textContent = 'Koneksi terputus, mencoba lagi…';
        }
        clearTimeout(timer);
        timer = setTimeout(check, POLL_MS);
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form) });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);
            await check();
        } catch {
            notify('Simulasi pembayaran gagal. Muat ulang halaman lalu coba lagi.', 'bi-exclamation-circle');
        }
        button.disabled = false;
    });

    // Browser memperlambat timer di tab yang tidak aktif; cek langsung saat pembeli kembali.
    document.addEventListener('visibilitychange', () => { if (!document.hidden) check(); });
    timer = setTimeout(check, POLL_MS);
}
