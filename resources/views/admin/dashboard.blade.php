@extends('layouts.admin')
@section('title', 'Dashboard Admin | '.config('toko.nama'))
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan koleksi dan pesanan '.config('toko.nama').'.')
@section('actions')<a class="btn btn-primary btn-sm" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>@endsection
@section('content')
<div class="row g-3 mb-4" data-reveal-stagger>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-box-seam"></i><h2>Total Produk</h2><strong>{{ number_format($productCount, 0, ',', '.') }}</strong><p>Jenis produk dalam katalog</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-receipt"></i><h2>Total Pesanan</h2><strong>{{ number_format($orderCount, 0, ',', '.') }}</strong><p>Seluruh status pesanan</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-exclamation-triangle"></i><h2>Stok Menipis</h2><strong>{{ number_format($lowStockCount, 0, ',', '.') }}</strong><p>Produk dengan stok 1–5; {{ $outOfStockCount }} produk habis</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-cash-coin"></i><h2>Nilai Pesanan Selesai</h2><strong class="fs-4">Rp {{ number_format($completedValue, 0, ',', '.') }}</strong><p>Simulasi dari pesanan berstatus selesai</p></article></div>
</div>

<section class="surface mb-4" aria-labelledby="order-statuses-title">
    <h2 id="order-statuses-title" class="h6 font-display text-uppercase mb-3">Status Pesanan</h2>
    <div class="row g-3">
        @foreach(\App\Models\Order::STATUS_LABELS as $status => $label)
            <div class="col-6 col-md-3"><div class="border rounded-4 p-3 d-flex align-items-center justify-content-between"><span class="status-badge status-badge--{{ $status }}">{{ $label }}</span><strong class="fs-4 font-display">{{ $statusCounts[$status] }}</strong></div></div>
        @endforeach
    </div>
</section>

<div class="row g-4">
    <div class="col-xl-6">
        <section class="surface h-100" aria-labelledby="latest-orders-title">
            <div class="d-flex justify-content-between mb-2"><h2 id="latest-orders-title" class="h6 font-display text-uppercase">Pesanan Terbaru</h2><a class="small" href="{{ route('admin.orders.index') }}">Lihat semua</a></div>
            <div class="list-group list-group-flush">
                @forelse($latestOrders as $order)
                    <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0" href="{{ route('admin.orders.show', $order) }}">
                        <div><strong class="d-block">{{ $order->reference }}</strong><span class="small text-muted-warm">{{ $order->customer_name }} · {{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span></div>
                        <div class="text-end"><span class="status-badge status-badge--{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span><div class="small mt-1">Rp {{ number_format($order->total, 0, ',', '.') }}</div></div>
                    </a>
                @empty<p class="text-muted-warm small py-3 mb-0">Belum ada pesanan. Pesanan dari checkout akan tampil di sini.</p>@endforelse
            </div>
        </section>
    </div>
    <div class="col-xl-6">
        <section class="surface h-100" aria-labelledby="low-stock-title">
            <div class="d-flex justify-content-between mb-2"><h2 id="low-stock-title" class="h6 font-display text-uppercase">Perlu Tambah Stok</h2><a class="small" href="{{ route('admin.products.index') }}">Kelola produk</a></div>
            <p class="stock-note">Menampilkan maksimal 5 produk dengan stok 0–5, dimulai dari stok terendah.</p>
            <div class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                    <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0" href="{{ route('admin.products.edit', $product) }}">
                        <div class="d-flex gap-3 align-items-center"><img class="thumb" src="{{ $product->image_url }}" alt="" width="48" height="48"><div><strong class="d-block">{{ $product->name }}</strong><span class="small text-muted-warm">{{ $product->category }}</span></div></div>
                        <span class="badge rounded-pill {{ $product->stock === 0 ? 'text-bg-danger' : 'text-bg-warning' }}">{{ $product->stock === 0 ? 'Habis' : 'Sisa '.$product->stock }}</span>
                    </a>
                @empty<p class="text-muted-warm small py-3 mb-0">{{ $productCount ? 'Stok aman. Tidak ada produk dengan stok 5 atau kurang.' : 'Belum ada produk. Tambahkan produk untuk mulai mengelola stok.' }}</p>@endforelse
            </div>
        </section>
    </div>
</div>
@endsection
