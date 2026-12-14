@extends('layouts.admin')
@section('title', 'Pesanan Masuk | '.config('toko.nama'))
@section('heading', 'Pesanan Masuk')
@section('subheading', 'Daftar pesanan demo yang tersimpan dari checkout.')
@section('content')
@include('admin.messages')
@include('admin.orders.filters')
<p class="stock-note mb-2">Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan.</p>
<div class="table-responsive surface p-0">
    <table class="table table-hover table-luxe mb-0">
        <caption class="visually-hidden">Daftar pesanan masuk</caption>
        <thead><tr><th class="ps-4">Nomor pesanan</th><th>Penerima</th><th>Produk</th><th>Total</th><th>Status</th><th>Tanggal</th><th class="pe-4"></th></tr></thead>
        <tbody>@forelse($orders as $order)
            <tr>
                <td class="ps-4 fw-semibold">{{ $order->reference }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->items_count }} jenis</td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td><span class="status-badge status-badge--{{ $order->status }}">{{ \App\Models\Order::STATUS_LABELS[$order->status] }}</span> @include('partials.payment-badge')@if($order->tracking_number)<span class="d-block small font-monospace text-muted-warm mt-1">{{ $order->tracking_number }}</span>@endif</td>
                <td class="small">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td class="pe-4 text-end text-nowrap">
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.orders.show', $order) }}">Detail</a>
                    <form class="d-inline" method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm-delete="Hapus pesanan {{ $order->reference }}? Riwayat pembayaran dan lacak paketnya ikut terhapus. Tindakan ini tidak bisa dibatalkan.">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm btn-icon-delete" type="submit" title="Hapus pesanan" aria-label="Hapus pesanan {{ $order->reference }}"><i class="bi bi-trash3"></i></button>
                    </form>
                </td>
            </tr>
        @empty<tr><td colspan="7" class="text-center py-5 text-muted-warm">Tidak ada pesanan pada daftar ini. Coba kata kunci atau status lain.</td></tr>@endforelse</tbody>
    </table>
</div>
{{ $orders->onEachSide(1)->links('admin.pagination') }}
@endsection
