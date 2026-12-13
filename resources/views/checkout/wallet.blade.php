{{-- Halaman yang terbuka di HP setelah QR di-scan: berperan sebagai aplikasi pembayaran (simulasi). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#14070a">
    <title>Dompet Demo | {{ config('toko.nama') }}</title>
    <link rel="icon" href="{{ asset('images/cahaya/icons/logo-nav.svg') }}" type="image/svg+xml">
    @viteReactRefresh
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="wallet">
    <main class="surface wallet__card text-center">
        <p class="small text-muted-warm mb-4"><i class="bi bi-wallet2 me-1 text-gold"></i>Dompet Demo</p>
        @if($order->paid_at)
            <div class="pay-check"><i class="bi bi-check-lg" aria-hidden="true"></i></div>
            <h1 class="h3 mt-4">Pembayaran Berhasil</h1>
            <p class="pay-amount">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            <p class="small text-muted-warm mb-0">Pesanan {{ $order->reference }} sudah lunas. Silakan kembali ke halaman toko.</p>
        @elseif(! $order->isPayable())
            <h1 class="h3">Tidak Bisa Dibayar</h1>
            <p class="small text-muted-warm mb-0">Pesanan {{ $order->reference }} sudah {{ strtolower(\App\Models\Order::STATUS_LABELS[$order->status]) }}.</p>
        @else
            <h1 class="h5 mb-1">{{ config('toko.nama') }}</h1>
            <p class="small text-muted-warm mb-4">Pesanan {{ $order->reference }}</p>
            <p class="pay-amount mb-4">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            <form action="{{ $payUrl }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-lg w-100" type="submit">BAYAR SEKARANG</button>
            </form>
            <p class="stock-note mt-3 mb-0">Simulasi tugas kuliah. Tidak ada uang yang berpindah.</p>
        @endif
    </main>
</body>
</html>
