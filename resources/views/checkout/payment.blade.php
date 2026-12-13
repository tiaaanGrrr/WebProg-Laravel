@extends('layouts.app')
@section('title', 'Pembayaran | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Langkah Terakhir', 'title' => 'Pembayaran', 'subtitle' => 'Nomor pesanan: <strong class="text-gold-light">'.e($order->reference).'</strong>', 'cjk' => '福'])

<section class="container-xl py-5" data-order-reference="{{ $order->reference }}" data-purchased-items="{{ json_encode(session('purchased_items', [])) }}">
    <div class="surface pay-card mx-auto" data-payment data-status-url="{{ route('payment.status', $order->reference) }}" data-reveal>
        <div data-payment-waiting>
            <div class="row g-4 g-md-5 align-items-center">
                <div class="col-md-6 text-center">
                    <div class="pay-qr" role="img" aria-label="Kode QR pembayaran demo untuk pesanan {{ $order->reference }}">{{ $qrCode }}</div>
                    <p class="pay-wait small mt-3 mb-0" role="status"><span class="spinner-border spinner-border-sm text-gold me-2" aria-hidden="true"></span><span data-payment-message>Menunggu pembayaran…</span></p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted-warm mb-1">Total pembayaran</p>
                    <p class="pay-amount">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
                    <ol class="small ps-3 mb-4">
                        <li>Scan QR dengan kamera HP.</li>
                        <li>Tekan <strong>Bayar Sekarang</strong> di halaman yang terbuka.</li>
                        <li>Halaman ini berubah sendiri setelah pembayaran masuk.</li>
                    </ol>
                    <form action="{{ $payUrl }}" method="POST" data-payment-simulate>
                        @csrf
                        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-phone me-1"></i>SIMULASIKAN PEMBAYARAN</button>
                    </form>
                    <p class="stock-note mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>QR demo untuk tugas kuliah, bukan QRIS asli. Tidak ada uang yang berpindah.</p>
                </div>
            </div>
        </div>
        <div class="text-center py-4" data-payment-done role="status" tabindex="-1" hidden>
            <div class="pay-check"><i class="bi bi-check-lg" aria-hidden="true"></i></div>
            <h2 class="h3 mt-4">Pembayaran Berhasil</h2>
            <p class="pay-amount mb-2">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            <p class="text-muted-warm mb-4">Pesanan Anda sudah lunas. Rincian pesanan akan terbuka sebentar lagi.</p>
            <a class="btn btn-outline-primary" href="{{ route('checkout.success', $order->reference) }}">Lihat Pesanan</a>
        </div>
    </div>
</section>
@endsection
