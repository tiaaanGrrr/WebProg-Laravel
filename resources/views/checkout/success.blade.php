@extends('layouts.app')
@section('title', 'Pesanan Tersimpan | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Terima Kasih', 'title' => 'Pesanan Berhasil Disimpan', 'subtitle' => 'Nomor pesanan: <strong class="text-gold-light">'.e($order->reference).'</strong><br>Ini pesanan demo untuk tugas kuliah, tanpa pembayaran atau pengiriman.', 'cjk' => '喜'])

<section class="container-xl py-5" data-order-reference="{{ $order->reference }}" data-purchased-items="{{ json_encode(session('purchased_items', [])) }}">
    <div class="row justify-content-center">
        <div class="col-lg-8" data-reveal>
            @include('partials.order-detail', ['order' => $order])
            <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                <button class="btn btn-primary" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
                <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Pesanan Saya</a>
                <a class="btn btn-outline-primary" href="{{ route('products.index') }}">Kembali ke Koleksi</a>
            </div>
        </div>
    </div>
</section>
@endsection
