{{--
    Panel chat bersama (pembeli & admin).
    $mine: 'customer' | 'admin'; $fetchUrl, $postUrl; $title, $subtitle; $messages (Collection<Message>)
    $deleteUrl + $deleteConfirm (opsional) — tombol "Hapus chat" di kepala panel
    $contextOrder (Order|null) — pesan pertama otomatis menyertakan nomor pesanan; $quick (array teks cepat)
--}}
@php
    $initial = $messages->map(fn ($m) => $m->toChat())->values();
    $json = json_encode($initial, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
@endphp
<div class="chat-shell" data-chat data-mine="{{ $mine }}" data-fetch-url="{{ $fetchUrl }}" data-post-url="{{ $postUrl }}" data-lenis-prevent>
    <div class="chat-shell__head">
        <span class="chat-shell__avatar"><i class="bi {{ $mine === 'admin' ? 'bi-person' : 'bi-shop' }}"></i></span>
        <div class="min-w-0">
            <strong class="d-block text-truncate">{{ $title }}</strong>
            <span class="small text-muted-warm">{{ $subtitle }}</span>
        </div>
        @if(! empty($deleteUrl))
            <form class="ms-auto" method="POST" action="{{ $deleteUrl }}" data-confirm-delete="{{ $deleteConfirm ?? 'Hapus semua pesan di chat ini?' }}">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger btn-sm" type="submit" title="Hapus chat" aria-label="Hapus chat"><i class="bi bi-trash3"></i><span class="d-none d-sm-inline ms-1">Hapus chat</span></button>
            </form>
        @endif
    </div>
    <div class="chat-log" data-chat-log role="log" aria-live="polite" aria-label="Riwayat chat">
        <div class="chat-empty {{ $initial->isEmpty() ? '' : 'd-none' }}" data-chat-empty>
            <i class="bi bi-chat-heart"></i>
            {{ $mine === 'admin' ? 'Belum ada pesan di percakapan ini.' : 'Ada pertanyaan soal produk, wangi hio, atau pesanan? Kirim pesan, admin akan membalas di sini.' }}
        </div>
    </div>
    <script type="application/json" data-chat-initial>{!! $json !!}</script>
    @if(! empty($quick))
        <div class="chat-quick" aria-label="Pesan cepat">
            @foreach($quick as $text)<button type="button" class="btn btn-sm btn-outline-primary rounded-pill" data-chat-quick>{{ $text }}</button>@endforeach
        </div>
    @endif
    @if($contextOrder ?? null)
        <div class="chat-context" data-chat-context>
            <i class="bi bi-receipt text-gold"></i>
            <span>Menanyakan pesanan <strong>{{ $contextOrder->reference }}</strong></span>
            <button type="button" class="btn-close btn-close-sm ms-auto" style="font-size:.6rem" aria-label="Jangan sertakan nomor pesanan" data-chat-context-clear></button>
        </div>
    @endif
    <form class="chat-form" method="POST" action="{{ $postUrl }}" data-chat-form>
        @csrf
        @if($contextOrder ?? null)<input type="hidden" name="order" value="{{ $contextOrder->reference }}" data-chat-order>@endif
        <label class="visually-hidden" for="chat-body">Tulis pesan</label>
        <textarea class="form-control" id="chat-body" name="body" rows="1" maxlength="1000" placeholder="Tulis pesan…" required data-chat-input></textarea>
        <button class="btn btn-primary" type="submit" aria-label="Kirim pesan" data-chat-send><i class="bi bi-send-fill"></i></button>
    </form>
    <p class="small text-danger px-3 pb-2 mb-0" data-chat-error role="alert" hidden></p>
</div>
