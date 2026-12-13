<div class="surface">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Rincian Pesanan</h2>
        <div class="d-flex flex-wrap justify-content-end gap-2">
            @include('partials.payment-badge')
            <span class="status-badge status-badge--{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span>
        </div>
    </div>
    <dl class="row small mb-3">
        <dt class="col-sm-4 text-muted-warm fw-normal">Nama penerima</dt><dd class="col-sm-8 fw-semibold">{{ $order->customer_name }}</dd>
        <dt class="col-sm-4 text-muted-warm fw-normal">Nomor HP</dt><dd class="col-sm-8">{{ $order->phone }}</dd>
        <dt class="col-sm-4 text-muted-warm fw-normal">Alamat</dt><dd class="col-sm-8" style="white-space: pre-wrap">{{ $order->address }}</dd>
        @if($order->notes)<dt class="col-sm-4 text-muted-warm fw-normal">Catatan</dt><dd class="col-sm-8" style="white-space: pre-wrap">{{ $order->notes }}</dd>@endif
        <dt class="col-sm-4 text-muted-warm fw-normal">Tanggal</dt><dd class="col-sm-8">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</dd>
        @if($order->paid_at)<dt class="col-sm-4 text-muted-warm fw-normal">Dibayar</dt><dd class="col-sm-8">{{ $order->paid_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB (simulasi)</dd>@endif
        @if($order->tracking_number)<dt class="col-sm-4 text-muted-warm fw-normal">Pengiriman</dt><dd class="col-sm-8">{{ $order->courierLabel() }} · <span class="font-monospace">{{ $order->tracking_number }}</span></dd>@endif
    </dl>
    @foreach($order->items as $item)
        <div class="order-line"><div class="flex-grow-1"><h3>{{ $item->product_name }}</h3><p>{{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p></div><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>
    @endforeach
    @if($order->discount > 0)
        <div class="d-flex justify-content-between small mt-3"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal(), 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between small text-success fw-semibold mt-1"><span><i class="bi bi-gift me-1"></i>{{ $order->package_name ?? 'Diskon paket' }}</span><span>−Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
    @endif
    <div class="order-total"><span>{{ $order->discount > 0 ? 'Total bayar' : 'Total produk' }}</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
</div>
