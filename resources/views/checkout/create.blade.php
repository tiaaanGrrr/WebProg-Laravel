@extends('layouts.app')
@section('title', 'Checkout | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Lengkapi Pesanan', 'title' => 'Checkout', 'subtitle' => 'Isi data penerima dan periksa kembali produk pilihan Anda.', 'cjk' => '吉'])

<section class="container-xl py-5">
    @include('admin.messages')
    <div class="row g-4">
        <div class="col-lg-7" data-reveal="left">
            <form class="surface" action="{{ route('checkout.store') }}" method="POST" data-order-form>
                @csrf
                <input type="hidden" name="checkout_token" value="{{ $token }}">
                <h2 class="h5 mb-4"><i class="bi bi-person-vcard me-2 text-gold"></i>Data Penerima</h2>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="customer_name">Nama penerima</label>
                        <input class="form-control" id="customer_name" name="customer_name" value="{{ old('customer_name', auth('customer')->user()->name) }}" autocomplete="name" maxlength="255" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Nomor HP</label>
                        <input class="form-control" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" minlength="8" maxlength="25" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Alamat lengkap</label>
                        <textarea class="form-control" id="address" name="address" rows="4" autocomplete="street-address" minlength="10" maxlength="2000" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="notes">Catatan (opsional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" maxlength="1000">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="alert alert-warning border-0 rounded-4 small mt-4"><i class="bi bi-info-circle me-1"></i>Simulasi tugas kuliah. Pembayaran memakai QR demo tanpa uang asli, dan pesanan tidak dikirim.</div>
                <button class="btn btn-primary btn-lg w-100 btn-shine" type="submit">LANJUT KE PEMBAYARAN</button>
                @if($discount > 0)
                    <a class="d-inline-block mt-3 small" href="{{ route('custom-package.index', ['isi' => collect($lines)->map(fn ($l) => $l['product']->id.':'.$l['quantity'])->implode(',')]) }}"><i class="bi bi-arrow-left me-1"></i>Kembali ubah Paket Custom</a>
                @else
                    <a class="d-inline-block mt-3 small" href="{{ route('products.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke katalog untuk mengubah keranjang</a>
                @endif
            </form>
        </div>
        <div class="col-lg-5" data-reveal="right">
            <aside class="surface position-sticky" style="top: 110px" aria-labelledby="summary-title">
                <h2 id="summary-title" class="h5 mb-3"><i class="bi bi-receipt me-2 text-gold"></i>Ringkasan Pesanan</h2>
                @foreach($lines as $line)
                    <article class="order-line">
                        <img src="{{ $line['product']->image_url }}" alt="" width="60" height="60">
                        <div class="flex-grow-1 min-w-0"><h3 class="text-truncate">{{ $line['product']->name }}</h3><p>{{ $line['quantity'] }} × Rp {{ number_format($line['product']->price, 0, ',', '.') }}</p></div>
                        <strong class="small">Rp {{ number_format($line['product']->price * $line['quantity'], 0, ',', '.') }}</strong>
                    </article>
                @endforeach
                @if($discount > 0)
                    <div class="d-flex justify-content-between small mt-3"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between small text-success fw-semibold mt-1"><span><i class="bi bi-gift me-1"></i>{{ $packageName }}</span><span>−Rp {{ number_format($discount, 0, ',', '.') }}</span></div>
                @endif
                <div class="order-total"><span>{{ $discount > 0 ? 'Total bayar' : 'Total produk' }}</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <p class="stock-note mt-2">Harga terbaru sesuai katalog toko.@if($discount > 0) Diskon paket dihitung otomatis oleh toko.@endif</p>
            </aside>
        </div>
    </div>
</section>
@endsection
