/**
 * Interaksi halaman pelacakan: tombol salin nomor resi.
 */
import { notify } from './cart.js';

export function initOrders() {
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                notify('Nomor resi tersalin.');
            } catch {
                window.prompt('Salin teks ini:', button.dataset.copy);
            }
        });
    });
}
