@extends('layouts.admin')
@section('print_title', 'Ringkasan Pesanan')
@section('title', 'Detail Pesanan | '.config('toko.nama'))
@section('eyebrow', 'Pesanan Masuk')
@section('heading', $order->reference)
@section('actions')
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.orders.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan</a>
    <form class="d-inline" method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm-delete="Hapus pesanan {{ $order->reference }}? Riwayat pembayaran dan lacak paketnya ikut terhapus. Tindakan ini tidak bisa dibatalkan.">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash3 me-1"></i>Hapus</button>
    </form>
@endsection
@section('content')
@include('admin.messages')
<div class="row g-4">
    <div class="col-lg-8">
        @include('partials.order-detail', ['order' => $order])
        <div class="mt-4">@include('partials.tracking-timeline', ['order' => $order])</div>
    </div>
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        {{-- ============ PENGIRIMAN ============ --}}
        <div class="surface no-print">
            <h2 class="h6 font-display text-uppercase mb-3"><i class="bi bi-truck me-1 text-gold"></i>Pengiriman</h2>
            @if($order->canShip())
                <form action="{{ route('admin.orders.ship', $order) }}" method="POST">
                    @csrf
                    <label class="form-label small" for="courier">Kurir</label>
                    <select class="form-select mb-2" id="courier" name="courier" required>
                        <option value="">Pilih kurir</option>
                        @foreach(\App\Models\Order::COURIERS as $key => $courier)<option value="{{ $key }}" @selected(old('courier') === $key)>{{ $courier['label'] }} ({{ $courier['eta'] }})</option>@endforeach
                    </select>
                    <label class="form-label small" for="tracking_number">Nomor resi <span class="text-muted-warm">(kosongkan = dibuat otomatis)</span></label>
                    <input class="form-control font-monospace mb-3" id="tracking_number" name="tracking_number" value="{{ old('tracking_number') }}" maxlength="30">
                    <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-up-right me-1"></i>SERAHKAN KE KURIR</button>
                </form>
            @elseif($order->canUpdateTracking())
                <p class="small mb-2">{{ $order->courierLabel() }} · <span class="font-monospace">{{ $order->tracking_number }}</span></p>
                <form action="{{ route('admin.orders.advance', $order) }}" method="POST" class="mb-3">
                    @csrf
                    <button class="btn btn-gold w-100" type="submit"><i class="bi bi-fast-forward me-1"></i>SIMULASI UPDATE BERIKUTNYA</button>
                    <p class="stock-note mt-2 mb-0">Menambah satu langkah otomatis: tiba di hub → kota tujuan → diantar → diterima.</p>
                </form>
                <details>
                    <summary class="small fw-semibold mb-2">Tambah update manual</summary>
                    <form action="{{ route('admin.orders.track', $order) }}" method="POST" class="mt-2">
                        @csrf
                        <label class="form-label small" for="stage">Tahap</label>
                        <select class="form-select form-select-sm mb-2" id="stage" name="stage" required>
                            @foreach(\App\Models\ShipmentEvent::ADMIN_STAGES as $stage)<option value="{{ $stage }}">{{ \App\Models\ShipmentEvent::STAGES[$stage]['label'] }}</option>@endforeach
                        </select>
                        <label class="form-label small" for="location">Lokasi</label>
                        <input class="form-control form-control-sm mb-2" id="location" name="location" maxlength="80" placeholder="Mis. Hub Bandung">
                        <label class="form-label small" for="description">Keterangan</label>
                        <input class="form-control form-control-sm mb-3" id="description" name="description" maxlength="200" placeholder="Kosongkan untuk teks bawaan">
                        <button class="btn btn-outline-primary btn-sm w-100" type="submit">SIMPAN UPDATE</button>
                    </form>
                </details>
            @elseif($order->delivered_at)
                <div class="alert alert-light border rounded-4 small mb-0"><i class="bi bi-house-check text-success me-1"></i>Paket diterima {{ $order->delivered_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB.</div>
            @elseif($order->isPayable())
                <p class="small text-muted-warm mb-0">Menunggu pembeli membayar lewat QR. Paket bisa dikirim setelah pesanan dibayar.</p>
            @elseif($order->paid_at && $order->status === 'baru')
                <p class="small text-muted-warm mb-0">Sudah dibayar. Ubah status ke <strong>Diproses</strong> dulu, lalu serahkan paket ke kurir di sini.</p>
            @else
                <p class="small text-muted-warm mb-0">Tidak ada pengiriman untuk pesanan ini.</p>
            @endif
        </div>

        <div class="surface no-print">
            <h2 class="h6 font-display text-uppercase mb-3">Ubah Status</h2>
            @if($order->nextStatuses())
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" data-order-status-form>
                    @csrf @method('PATCH')
                    <input type="hidden" name="current_status" value="{{ $order->status }}">
                    <label class="form-label small" for="status">Status berikutnya</label>
                    <select class="form-select mb-2" id="status" name="status" required>
                        <option value="">Pilih status</option>
                        @foreach($order->nextStatuses() as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                    </select>
                    <p class="stock-note mb-3">Pembatalan mengembalikan stok. Pesanan selesai atau dibatalkan tidak bisa dibuka kembali.</p>
                    <button class="btn btn-primary w-100" type="submit">SIMPAN STATUS</button>
                </form>
            @else
                <div class="alert alert-light border rounded-4 small mb-0">{{ $order->status === 'diproses' ? 'Paket sedang dikirim. Status selesai otomatis saat paket diterima.' : 'Pesanan sudah '.strtolower(\App\Models\Order::STATUS_LABELS[$order->status]).'. Status tidak bisa diubah lagi.' }}</div>
            @endif
            <button class="btn btn-outline-primary w-100 mt-3" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
        </div>
    </div>
</div>
@endsection
