@extends('layouts.admin')
@section('title', 'Detail Pesanan | '.config('toko.nama'))
@section('eyebrow', 'Pesanan Masuk')
@section('heading', $order->reference)
@section('actions')<a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.orders.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke Pesanan</a>@endsection
@section('content')
@include('admin.messages')
<div class="row g-4">
    <div class="col-lg-8">@include('partials.order-detail', ['order' => $order])</div>
    <div class="col-lg-4">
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
                    <p class="stock-note mb-3">Pembatalan mengembalikan stok produk yang masih ada. Pesanan selesai atau dibatalkan tidak bisa dibuka kembali.</p>
                    <button class="btn btn-primary w-100" type="submit">SIMPAN STATUS</button>
                </form>
            @else
                <div class="alert alert-light border rounded-4 small mb-0">Pesanan sudah {{ strtolower(\App\Models\Order::STATUS_LABELS[$order->status]) }}. Status tidak bisa diubah lagi.</div>
            @endif
            <button class="btn btn-outline-primary w-100 mt-3" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
        </div>
    </div>
</div>
@endsection
