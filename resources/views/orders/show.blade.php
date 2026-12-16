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
            @if($order->canBeReviewed())@include('orders.review-form', ['order' => $order])@endif
            @if($order->canUpdateTracking())
                <div class="surface mt-4 no-print d-flex flex-wrap align-items-center justify-content-between gap-3" id="konfirmasi">
                    <div>
                        <h2 class="h6 mb-1"><i class="bi bi-box2-heart text-gold me-1"></i>Sudah menerima paket?</h2>
                        <p class="small text-muted-warm mb-0">Konfirmasi setelah barang sampai dan sesuai. Setelah itu Anda bisa memberi rating.</p>
                        @error('stage')<p class="small text-danger mb-0 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <form method="POST" action="{{ route('orders.complete', $order->reference) }}" data-confirm-delete="Konfirmasi pesanan {{ $order->reference }} sudah diterima? Pesanan akan ditandai selesai.">
                        @csrf
                        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>PESANAN DITERIMA</button>
                    </form>
                </div>
            @endif
            <div class="d-flex flex-wrap gap-2 mt-4 no-print">
                @if($order->isPayable())<a class="btn btn-primary" href="{{ route('payment.show', $order->reference) }}"><i class="bi bi-qr-code me-1"></i>BAYAR SEKARANG</a>@endif
                <button class="btn btn-primary" type="button" data-print-order><i class="bi bi-printer me-1"></i>CETAK RINGKASAN</button>
                <a class="btn btn-outline-primary" href="{{ route('chat.show', ['pesanan' => $order->reference]) }}"><i class="bi bi-chat-dots me-1"></i>Tanya Admin</a>
                <a class="btn btn-outline-primary" href="{{ route('orders.index') }}">Kembali ke Pesanan Saya</a>
            </div>
        </div>
    </div>
</section>
@endsection
