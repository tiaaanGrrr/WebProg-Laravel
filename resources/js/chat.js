/*
 * Chat pembeli ↔ admin.
 * Pesan baru diambil berkala (polling) hanya saat tab sedang dilihat, jadi tetap ringan
 * dan berjalan di hosting serverless (Vercel) tanpa WebSocket.
 * Semua teks dirender lewat textContent sehingga aman dari HTML/script yang diketik pengguna.
 */
import { notify } from './cart.js';

const POLL_MS = 4000;

export function initChat() {
    const root = document.querySelector('[data-chat]');
    if (!root) return;

    const mine = root.dataset.mine;
    const log = root.querySelector('[data-chat-log]');
    const empty = root.querySelector('[data-chat-empty]');
    const form = root.querySelector('[data-chat-form]');
    const input = root.querySelector('[data-chat-input]');
    const send = root.querySelector('[data-chat-send]');
    const errorBox = root.querySelector('[data-chat-error]');
    const token = form.querySelector('input[name="_token"]')?.value ?? '';
    const seen = new Set();
    let lastId = 0;
    let lastDate = '';
    let timer;
    let busy = false;

    function bubble(message) {
        if (seen.has(message.id)) return;
        seen.add(message.id);
        lastId = Math.max(lastId, message.id);
        empty?.classList.add('d-none');

        if (message.date !== lastDate) {
            const day = document.createElement('div');
            day.className = 'chat-day';
            day.textContent = message.date;
            log.append(day);
            lastDate = message.date;
        }

        const el = document.createElement('div');
        el.className = `chat-bubble ${message.sender === mine ? 'chat-bubble--mine' : 'chat-bubble--theirs'}`;
        if (message.order) {
            const tag = document.createElement('span');
            tag.className = 'chat-bubble__order';
            tag.textContent = `🧾 ${message.order}`;
            el.append(tag, document.createElement('br'));
        }
        el.append(document.createTextNode(message.body));
        const meta = document.createElement('span');
        meta.className = 'chat-bubble__meta';
        meta.textContent = message.sender === mine ? `${message.time} ✓` : message.time;
        el.append(meta);
        log.append(el);
    }

    function scrollDown(force = false) {
        const nearBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 120;
        if (force || nearBottom) log.scrollTop = log.scrollHeight;
    }

    async function poll() {
        if (document.hidden) return;
        try {
            const url = new URL(root.dataset.fetchUrl, window.location.origin);
            url.searchParams.set('after', String(lastId));
            const res = await fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin', cache: 'no-store' });
            if (!res.ok) return;
            const { messages } = await res.json();
            if (messages.length) {
                messages.forEach(bubble);
                scrollDown();
            }
        } catch { /* jaringan putus sebentar: coba lagi di putaran berikutnya */ }
    }

    function autoGrow() {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 128)}px`;
    }

    async function submit(event) {
        event.preventDefault();
        const body = input.value.trim();
        if (!body || busy) return;
        busy = true;
        send.disabled = true;
        if (errorBox) errorBox.hidden = true;
        const data = new FormData(form);
        data.set('body', body);
        try {
            const res = await fetch(root.dataset.postUrl, {
                method: 'POST',
                body: data,
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token },
                credentials: 'same-origin',
            });
            if (res.status === 419) { window.location.reload(); return; }
            const json = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(json.message || 'Pesan gagal dikirim. Coba lagi.');
            bubble(json.message);
            input.value = '';
            autoGrow();
            scrollDown(true);
            // Nomor pesanan cukup dilampirkan sekali di pesan pertama
            root.querySelector('[data-chat-order]')?.remove();
            root.querySelector('[data-chat-context]')?.remove();
            root.querySelector('.chat-quick')?.remove();
        } catch (error) {
            if (errorBox) { errorBox.textContent = error.message; errorBox.hidden = false; }
            if (document.getElementById('site-toast')) notify(error.message, 'bi-exclamation-circle');
        } finally {
            busy = false;
            send.disabled = false;
            input.focus();
        }
    }

    // Pesan awal dari server
    try {
        JSON.parse(root.querySelector('[data-chat-initial]')?.textContent || '[]').forEach(bubble);
    } catch { /* abaikan */ }
    scrollDown(true);

    form.addEventListener('submit', submit);
    input.addEventListener('input', autoGrow);
    input.addEventListener('keydown', (event) => {
        // Enter = kirim, Shift+Enter = baris baru
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });
    root.querySelectorAll('[data-chat-quick]').forEach((button) => button.addEventListener('click', () => {
        input.value = button.textContent.trim();
        autoGrow();
        input.focus();
    }));
    root.querySelector('[data-chat-context-clear]')?.addEventListener('click', () => {
        root.querySelector('[data-chat-order]')?.remove();
        root.querySelector('[data-chat-context]')?.remove();
    });

    timer = setInterval(poll, POLL_MS);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
    window.addEventListener('pagehide', () => clearInterval(timer));
}

/* Teks di samping bintang pada form penilaian ("Sangat bagus", dst). */
export function initReviewForm() {
    const labels = { 1: 'Sangat buruk', 2: 'Kurang', 3: 'Cukup', 4: 'Bagus', 5: 'Sangat bagus' };
    document.querySelectorAll('#penilaian fieldset').forEach((set) => {
        const caption = set.querySelector('[data-star-caption]');
        set.addEventListener('change', (event) => {
            if (caption && event.target.matches('input[type="radio"]')) caption.textContent = labels[event.target.value];
        });
    });
}
