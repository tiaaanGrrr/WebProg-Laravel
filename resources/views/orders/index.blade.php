@extends('layouts.app')
@section('title', 'Pesanan Saya | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Riwayat Belanja', 'title' => 'Pesanan Saya', 'subtitle' => 'Lihat rincian dan status terbaru pesanan Anda.', 'cjk' => '安'])

<section class="container-xl py-5">
    <div class="alert alert-light border rounded-4 small"><i class="bi bi-shield-lock me-1 text-gold"></i>Riwayat terhubung ke akun Anda dan bisa dibuka kembali setelah masuk, termasuk dari browser lain.</div>
    <p class="stock-note mb-3">Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan.</p>
    <div class="d-grid gap-3" data-reveal-stagger>
        @forelse($orders as $order)
            <article class="surface d-flex flex-wrap gap-3 align-items-center justify-content-between">
                <div>
                    <h2 class="h5 mb-1">{{ $order->reference }}</h2>
                    <p class="small text-muted-warm mb-0">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB · {{ $order->items_count }} jenis produk</p>
                </div>
                <div class="text-md-end">
                    @include('partials.payment-badge')
                    <span class="status-badge status-badge--{{ $order->status }}">{{ $order->status === 'diproses' && $order->tracking_number ? $order->journeyLabel() : \App\Models\Order::STATUS_LABELS[$order->status] }}</span>
                    <p class="price mt-1">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                </div>
                <div class="d-flex flex-column gap-1 align-items-stretch">
                    @if($order->canBeReviewed() && (int) $order->reviews_count === 0)
                        <a class="btn btn-primary btn-sm" href="{{ route('orders.show', $order->reference) }}#penilaian"><i class="bi bi-star me-1"></i>Beri Penilaian</a>
                    @elseif($order->canBeReviewed())
                        <span class="badge rounded-pill badge-review"><i class="bi bi-star-fill me-1"></i>Sudah dinilai</span>
                    @endif
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('orders.show', $order->reference) }}">{{ $order->tracking_number ? 'Lacak' : 'Lihat Detail' }}</a>
                </div>
            </article>
        @empty
            <div class="surface text-center py-5">
                <div class="display-4 text-gold mb-3"><i class="bi bi-bag-heart"></i></div>
                <h2 class="h4">Belum Ada Pesanan di Sini</h2>
                <p class="text-muted-warm">Buat pesanan melalui keranjang untuk melihat riwayatnya di halaman ini.</p>
                <a class="btn btn-primary" href="{{ route('products.index') }}">Lihat Koleksi</a>
            </div>
        @endforelse
    </div>
    {{ $orders->onEachSide(1)->links('admin.pagination') }}
</section>
@endsection
