@extends('layouts.admin')
@section('title', 'Dashboard Admin | '.config('toko.nama'))
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan koleksi dan pesanan '.config('toko.nama').'.')
@section('actions')<a class="btn btn-primary btn-sm" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>@endsection
@section('content')
@include('admin.messages')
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

<div class="row g-4 mb-4">
    <div class="col-xl-5">
        <section class="surface h-100" aria-labelledby="fulfilment-title">
            <h2 id="fulfilment-title" class="h6 font-display text-uppercase mb-3">Perlu Ditindaklanjuti</h2>
            <div class="d-grid gap-2">
                <a class="todo-row" href="{{ route('admin.orders.index', ['status' => 'baru']) }}"><span><i class="bi bi-hourglass-split"></i>Menunggu pembayaran</span><strong>{{ $awaitingPayment }}</strong></a>
                <a class="todo-row" href="{{ route('admin.orders.index', ['status' => 'diproses']) }}"><span><i class="bi bi-box-seam"></i>Lunas, siap dikirim</span><strong>{{ $readyToShip }}</strong></a>
                <a class="todo-row" href="{{ route('admin.orders.index', ['status' => 'diproses']) }}"><span><i class="bi bi-truck"></i>Dalam pengiriman</span><strong>{{ $inTransit }}</strong></a>
            </div>
        </section>
    </div>
    <div class="col-xl-7">
        <section class="surface h-100" aria-labelledby="bestseller-admin-title">
            <h2 id="bestseller-admin-title" class="h6 font-display text-uppercase mb-1">Produk Terlaris</h2>
            <p class="stock-note">Jumlah unit terjual dari pesanan yang tidak dibatalkan.</p>
            @php $maxSold = max(1, (int) ($bestSellers->first()->sold_count ?? 1)); @endphp
            @forelse($bestSellers as $product)
                <div class="bestseller-row">
                    <span class="bestseller-row__rank">{{ $loop->iteration }}</span>
                    <img class="thumb" src="{{ $product->image_url }}" alt="" width="40" height="40">
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between gap-2"><strong class="text-truncate">{{ $product->name }}</strong><span class="small fw-semibold">{{ (int) $product->sold_count }} terjual</span></div>
                        <div class="bestseller-row__bar"><span style="width: {{ round((int) $product->sold_count / $maxSold * 100) }}%"></span></div>
                    </div>
                </div>
            @empty<p class="text-muted-warm small py-3 mb-0">Belum ada penjualan. Produk terlaris muncul setelah ada pesanan.</p>@endforelse
        </section>
    </div>
</div>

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

{{-- Untuk demo: kosongkan semua pesanan --}}
<section class="surface danger-zone mt-4" aria-labelledby="reset-orders-title">
    <details @if($errors->has('confirmation')) open @endif>
        <summary class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-octagon text-danger"></i>
            <h2 id="reset-orders-title" class="h6 font-display text-uppercase mb-0">Kosongkan Semua Pesanan</h2>
            <span class="small text-muted-warm ms-auto">untuk demo</span>
        </summary>
        <div class="mt-3">
            <p class="small mb-2">Menghapus <strong>{{ $orderCount ?? \App\Models\Order::count() }} pesanan</strong> beserta rincian barang, pembayaran, dan riwayat lacak paket. Stok dari pesanan yang belum dibatalkan dikembalikan ke produk. Akun pelanggan dan produk tidak dihapus. <strong class="text-danger">Tindakan ini tidak bisa dibatalkan.</strong></p>
            <form method="POST" action="{{ route('admin.orders.reset') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-sm-7 col-lg-5">
                    <label class="form-label small" for="reset-confirmation">Ketik <code>{{ \App\Http\Controllers\AdminOrderResetController::CONFIRMATION }}</code> untuk konfirmasi</label>
                    <input class="form-control @error('confirmation') is-invalid @enderror" id="reset-confirmation" name="confirmation" autocomplete="off" required>
                    @error('confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-5 col-lg-3">
                    <button class="btn btn-danger w-100" type="submit"><i class="bi bi-trash3 me-1"></i>Kosongkan Pesanan</button>
                </div>
            </form>
        </div>
    </details>
</section>
@endsection
