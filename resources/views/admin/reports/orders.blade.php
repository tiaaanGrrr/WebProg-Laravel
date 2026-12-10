@extends('layouts.admin')
@section('title', 'Laporan Pesanan | '.config('toko.nama'))
@section('eyebrow', 'Rekap Toko')
@section('heading', 'Laporan Pesanan')
@section('subheading', 'Ringkasan berdasarkan tanggal pesanan dibuat (WIB). Semua nilai berasal dari pesanan demo.')
@section('actions')<a class="btn btn-gold btn-sm" href="{{ route('admin.reports.orders.export', $filters) }}"><i class="bi bi-filetype-csv me-1"></i>Unduh CSV</a>@endsection
@section('content')
@include('admin.messages')
<form class="surface row g-3 align-items-end mb-4" action="{{ route('admin.reports.orders') }}" method="GET">
    <div class="col-md-3"><label class="form-label small" for="r-from">Tanggal mulai</label><input class="form-control" id="r-from" type="date" name="from" value="{{ $filters['from'] }}" required></div>
    <div class="col-md-3"><label class="form-label small" for="r-to">Tanggal akhir</label><input class="form-control" id="r-to" type="date" name="to" value="{{ $filters['to'] }}" required></div>
    <div class="col-md-3"><label class="form-label small" for="r-status">Status</label><select class="form-select" id="r-status" name="status"><option value="">Semua status</option>@foreach(\App\Models\Order::STATUS_LABELS as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill" type="submit">Tampilkan</button><a class="btn btn-outline-secondary" href="{{ route('admin.reports.orders') }}">Bulan Ini</a></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-receipt"></i><h2>Jumlah Pesanan</h2><strong>{{ number_format($orderCount, 0, ',', '.') }}</strong><p>Seluruh hasil filter</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-wallet2"></i><h2>Nilai Seluruh Hasil</h2><strong class="fs-4">Rp {{ number_format($totalValue, 0, ',', '.') }}</strong><p>Termasuk pesanan dibatalkan jika masuk filter</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-check2-circle"></i><h2>Nilai Pesanan Selesai</h2><strong class="fs-4">Rp {{ number_format($completedValue, 0, ',', '.') }}</strong><p>Hanya pesanan berstatus selesai</p></article></div>
    <div class="col-sm-6 col-xl-3"><article class="metric-card"><i class="bi bi-x-circle"></i><h2>Dibatalkan</h2><strong>{{ number_format($cancelledCount, 0, ',', '.') }}</strong><p>Jumlah pesanan dibatalkan dalam hasil filter</p></article></div>
</div>

<p class="stock-note mb-2">CSV memuat semua hasil filter, bukan hanya halaman ini. Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan.</p>
<div class="table-responsive surface p-0">
    <table class="table table-hover table-luxe mb-0">
        <caption class="visually-hidden">Hasil laporan pesanan</caption>
        <thead><tr><th class="ps-4">Nomor Pesanan</th><th>Tanggal (WIB)</th><th>Status</th><th>Jenis Produk</th><th>Total Produk</th><th class="pe-4"></th></tr></thead>
        <tbody>@forelse($orders as $order)
            <tr>
                <td class="ps-4 fw-semibold">{{ $order->reference }}</td>
                <td class="small">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td><span class="status-badge status-badge--{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span></td>
                <td>{{ $order->items_count }}</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="pe-4 text-end"><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
            </tr>
        @empty<tr><td colspan="6" class="text-center py-5 text-muted-warm">Tidak ada pesanan pada periode dan status yang dipilih.</td></tr>@endforelse</tbody>
    </table>
</div>
{{ $orders->onEachSide(1)->links('admin.pagination') }}
@endsection
