@extends('layouts.app')
@section('title', 'Chat Admin | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Layanan Pembeli', 'title' => 'Chat dengan Admin', 'subtitle' => 'Tanyakan produk, wangi hio, atau status pesanan Anda langsung ke toko.', 'cjk' => '問'])

<section class="container-xl py-5">
    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            @if(session('status'))<div class="alert alert-success small py-2" role="status">{{ session('status') }}</div>@endif
            @include('chat.panel', [
                'mine' => 'customer',
                'fetchUrl' => route('chat.messages'),
                'postUrl' => route('chat.store'),
                'title' => 'Admin '.config('toko.nama'),
                'subtitle' => 'Biasanya membalas di jam operasional toko',
                'messages' => $messages,
                'contextOrder' => $contextOrder,
                'deleteUrl' => $messages->isNotEmpty() ? route('chat.destroy') : null,
                'deleteConfirm' => 'Hapus seluruh riwayat chat dengan admin? Pesan akan hilang untuk Anda dan admin.',
                'quick' => $messages->isEmpty() ? ['Apakah stok produk ini tersedia?', 'Hio mana yang wanginya paling lembut?', 'Kapan pesanan saya dikirim?'] : [],
            ])
        </div>
        <aside class="col-lg-4">
            <div class="surface">
                <h2 class="h6 mb-3"><i class="bi bi-receipt text-gold me-1"></i>Tanya tentang pesanan</h2>
                @forelse($orders as $order)
                    <a class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none small {{ $contextOrder?->id === $order->id ? 'fw-semibold' : '' }}" href="{{ route('chat.show', ['pesanan' => $order->reference]) }}">
                        <span>{{ $order->reference }}</span>
                        <span class="status-badge status-badge--{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span>
                    </a>
                @empty
                    <p class="small text-muted-warm mb-0">Belum ada pesanan. Anda tetap bisa bertanya soal produk.</p>
                @endforelse
                <p class="small text-muted-warm mt-3 mb-0">Pilih pesanan agar nomornya ikut terkirim bersama pesan Anda.</p>
            </div>
        </aside>
    </div>
</section>
@endsection
