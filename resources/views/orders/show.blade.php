@extends('layouts.app')
@section('title', 'Detail Pesanan '.$order->reference.' | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Pesanan Saya', 'title' => $order->reference, 'subtitle' => 'Ringkasan pesanan demo, tanpa pembayaran atau pengiriman.', 'crumbs' => ['Pesanan Saya' => route('orders.index'), $order->reference => null]])

<section class="container-xl py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8" data-reveal>
            @include('partials.order-detail', ['order' => $order])
            <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                <button class="btn btn-primary" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
                <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Kembali ke Pesanan Saya</a>
            </div>
        </div>
    </div>
</section>
@endsection
