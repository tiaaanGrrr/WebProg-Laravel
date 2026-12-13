@extends('layouts.app')
@section('print_title', 'Ringkasan Pesanan')
@section('title', 'Detail Pesanan '.$order->reference.' | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Pesanan Saya', 'title' => $order->reference, 'subtitle' => e($order->journeyLabel()), 'crumbs' => ['Pesanan Saya' => route('orders.index'), $order->reference => null]])

<section class="container-xl py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8" data-reveal>
            @include('partials.tracking-timeline', ['order' => $order])
            <div class="mt-4">@include('partials.order-detail', ['order' => $order])</div>
            <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                @if($order->isPayable())<a class="btn btn-primary" href="{{ route('payment.show', $order->reference) }}"><i class="bi bi-qr-code me-1"></i>BAYAR SEKARANG</a>@endif
                <button class="btn btn-primary" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
                <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Kembali ke Pesanan Saya</a>
            </div>
        </div>
    </div>
</section>
@endsection
