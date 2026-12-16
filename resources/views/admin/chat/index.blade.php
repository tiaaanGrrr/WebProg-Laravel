@extends('layouts.admin')
@section('title', 'Chat Pembeli | '.config('toko.nama'))
@section('heading', 'Chat Pembeli')
@section('subheading', 'Balas pertanyaan pembeli. Pesan baru muncul otomatis tanpa perlu memuat ulang halaman.')
@section('content')
@include('admin.messages')
<div class="row g-3">
    <div class="col-lg-4 {{ $active ? 'd-none d-lg-block' : '' }}">
        <div class="surface p-0 chat-inbox" aria-label="Daftar percakapan">
            @forelse($conversations as $conversation)
                <a class="chat-inbox__item {{ $active?->id === $conversation->id ? 'active' : '' }}" href="{{ route('admin.chat.show', $conversation) }}">
                    <span class="review-item__avatar flex-none">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($conversation->user?->name ?? 'P', 0, 1)) }}</span>
                    <span class="flex-grow-1 min-w-0">
                        <span class="d-flex justify-content-between gap-2">
                            <strong class="small text-truncate">{{ $conversation->user?->name }}</strong>
                            <span class="small text-muted-warm text-nowrap">{{ $conversation->last_message_at?->timezone('Asia/Jakarta')->format('d/m H:i') }}</span>
                        </span>
                        <span class="d-flex justify-content-between gap-2 align-items-center">
                            <span class="chat-inbox__preview">@if($conversation->latestMessage?->sender === 'admin')<i class="bi bi-reply me-1"></i>@endif{{ \Illuminate\Support\Str::limit($conversation->latestMessage?->body, 60) }}</span>
                            @if($conversation->admin_unread)<span class="chat-unread-dot">{{ $conversation->admin_unread }}</span>@endif
                        </span>
                    </span>
                </a>
            @empty
                <div class="text-center text-muted-warm py-5 px-3"><i class="bi bi-chat-square-dots display-6 d-block mb-2 text-gold"></i>Belum ada pembeli yang mengirim pesan.</div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-8">
        @if($active)
            <a class="btn btn-sm btn-link px-0 mb-2 d-lg-none" href="{{ route('admin.chat.index') }}"><i class="bi bi-arrow-left me-1"></i>Semua percakapan</a>
            @include('chat.panel', [
                'mine' => 'admin',
                'fetchUrl' => route('admin.chat.messages', $active),
                'postUrl' => route('admin.chat.store', $active),
                'title' => $active->user?->name ?? 'Pembeli',
                'subtitle' => $active->user?->email,
                'messages' => $messages,
                'contextOrder' => null,
                'deleteUrl' => route('admin.chat.destroy', $active),
                'deleteConfirm' => 'Hapus percakapan dengan '.($active->user?->name ?? 'pembeli ini').'? Semua pesannya ikut terhapus.',
                'quick' => ['Halo, terima kasih sudah menghubungi kami 🙏', 'Stok tersedia, silakan dipesan.', 'Pesanan Anda sedang kami proses.'],
            ])
            @if($orders->isNotEmpty())
                <div class="surface mt-3">
                    <h2 class="h6 mb-2"><i class="bi bi-receipt text-gold me-1"></i>Pesanan terakhir pembeli ini</h2>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($orders as $order)
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $order) }}">{{ $order->reference }} · {{ \App\Models\Order::STATUS_LABELS[$order->status] }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <div class="surface text-center text-muted-warm py-5 d-none d-lg-block"><i class="bi bi-chat-left-text display-6 d-block mb-2 text-gold"></i>Pilih percakapan di sebelah kiri untuk membaca dan membalas.</div>
        @endif
    </div>
</div>
@endsection
