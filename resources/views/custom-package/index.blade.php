@extends('layouts.app')
@section('title', 'Buat Paket Custom | '.config('toko.nama'))
@section('content')
@php
    $tiers = \App\Support\CustomPackage::tiers();
    $tierText = collect($tiers)->map(fn ($p, $min) => $min.'+ kebutuhan hemat '.$p.'%')->implode(' · ');
@endphp
@include('partials.page-hero', [
    'eyebrow' => 'Paket Sembahyang Sesuai Kebutuhan',
    'title' => 'Buat Paket Custom',
    'subtitle' => 'Pilih sendiri perlengkapannya. Total dihitung otomatis dan beli sebagai paket lebih hemat dibanding satuan.',
    'cjk' => '合',
    'crumbs' => ['Beranda' => route('home'), 'Paket Custom' => null],
])

<section class="container-xl py-5" data-custom-package>
    @include('admin.messages')
    <div class="pkg-tiers surface mb-4" data-reveal>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <span class="pkg-tiers__icon"><i class="bi bi-gift"></i></span>
            <div class="flex-grow-1">
                <h2 class="h6 mb-1">Makin lengkap, makin hemat</h2>
                <p class="small text-muted-warm mb-0">{{ $tierText }}. Hitungan "kebutuhan" = kelompok perlengkapan berbeda (hio, lilin, hiolo, dst.).</p>
            </div>
            <a class="btn btn-outline-primary btn-sm rounded-pill" href="{{ route('altar.show') }}"><i class="bi bi-box me-1"></i>Coba di Simulasi Altar 3D</a>
        </div>
        <div class="pkg-progress mt-3" aria-hidden="true">
            @foreach(range(1, max(array_keys($tiers)) ) as $step)
                <span class="pkg-progress__step" data-pkg-step="{{ $step }}">@isset($tiers[$step]){{ $tiers[$step] }}%@endisset</span>
            @endforeach
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($groups as $group)
                <section class="pkg-group mb-4" data-pkg-group="{{ $group['key'] }}" aria-labelledby="need-{{ $group['key'] }}">
                    <header class="d-flex align-items-start gap-3 mb-3">
                        <span class="pkg-group__icon"><i class="bi {{ $group['need']['icon'] }}"></i></span>
                        <div class="flex-grow-1">
                            <h2 class="h5 mb-1" id="need-{{ $group['key'] }}">{{ $group['need']['label'] }}
                                <span class="badge rounded-pill {{ $group['need']['wajib'] ? 'text-bg-danger' : 'text-bg-light border' }} align-middle ms-1">{{ $group['need']['wajib'] ? 'Utama' : 'Pelengkap' }}</span>
                                <i class="bi bi-check-circle-fill text-success ms-1 d-none" data-pkg-done aria-label="sudah dipilih"></i>
                            </h2>
                            <p class="small text-muted-warm mb-0">{{ $group['need']['saran'] }}</p>
                        </div>
                    </header>
                    <div class="row g-3">
                        @foreach($group['products'] as $product)
                            <div class="col-sm-6 col-xl-4">
                                <article class="pkg-option" data-pkg-option="{{ $product->id }}">
                                    <img src="{{ $product->image_url }}" alt="" loading="lazy" width="96" height="96">
                                    <div class="pkg-option__body">
                                        <h3>{{ $product->name }}</h3>
                                        <p class="price mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        @if($group['recommended'] === $product->id && $product->sold_count)
                                            <span class="pkg-option__tag"><i class="bi bi-star-fill"></i> Terlaris</span>
                                        @endif
                                        <div class="btn-group btn-group-sm qty-group mt-2" role="group" aria-label="Jumlah {{ $product->name }}">
                                            <button class="btn btn-outline-secondary" type="button" data-pkg-dec aria-label="Kurangi {{ $product->name }}"><i class="bi bi-dash"></i></button>
                                            <span class="btn btn-light disabled px-3 fw-semibold" data-pkg-qty>0</span>
                                            <button class="btn btn-outline-secondary" type="button" data-pkg-inc aria-label="Tambah {{ $product->name }}"><i class="bi bi-plus"></i></button>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <div class="col-lg-4">
            <aside class="surface pkg-summary position-sticky" style="top: 110px" id="ringkasan-paket" aria-labelledby="pkg-summary-title">
                <h2 id="pkg-summary-title" class="h5 mb-3"><i class="bi bi-basket me-2 text-gold"></i>Paket Saya</h2>
                <p class="small text-muted-warm" data-pkg-empty>Belum ada produk. Tekan <i class="bi bi-plus"></i> pada produk yang ingin dimasukkan.</p>
                <ul class="pkg-lines list-unstyled mb-0" data-pkg-lines></ul>

                <div class="pkg-totals mt-3">
                    <div class="d-flex justify-content-between small"><span>Harga satuan</span><span data-pkg-subtotal>Rp 0</span></div>
                    <div class="d-flex justify-content-between small text-success fw-semibold mt-1"><span data-pkg-discount-label>Diskon paket</span><span data-pkg-discount>−Rp 0</span></div>
                    <div class="order-total"><span>Harga paket</span><strong data-pkg-total>Rp 0</strong></div>
                </div>
                <p class="pkg-next small mb-3" data-pkg-next></p>

                <div class="pkg-recos" data-pkg-recos hidden>
                    <h3 class="h6 mb-2"><i class="bi bi-lightbulb me-1 text-gold"></i>Perlengkapan yang belum ada</h3>
                    <ul class="list-unstyled mb-0" data-pkg-reco-list></ul>
                </div>

                <form action="{{ route('custom-package.checkout') }}" method="POST" class="mt-3" data-pkg-form>
                    @csrf
                    <div data-pkg-inputs></div>
                    <button class="btn btn-primary w-100 btn-shine" type="submit" data-pkg-buy disabled>
                        <i class="bi bi-gift me-1"></i>Beli sebagai Paket <span data-pkg-save></span>
                    </button>
                </form>
                <button class="btn btn-outline-secondary w-100 mt-2" type="button" data-pkg-cart disabled>
                    <i class="bi bi-bag-plus me-1"></i>Masukkan ke Keranjang (harga satuan)
                </button>
                <a class="btn btn-link w-100 mt-1 small" href="{{ route('altar.show') }}" data-pkg-altar><i class="bi bi-box me-1"></i>Lihat penataan di Simulasi Altar</a>
            </aside>
        </div>
    </div>

    {{-- Bar ringkas di layar HP --}}
    <div class="pkg-mobilebar d-lg-none" data-pkg-mobilebar hidden>
        <div><small class="d-block text-muted-warm" data-pkg-mobile-note>Harga paket</small><strong data-pkg-mobile-total>Rp 0</strong></div>
        <a class="btn btn-primary btn-sm rounded-pill" href="#ringkasan-paket">Lihat Paket</a>
    </div>
</section>

@php($pkgData = ['groups' => \App\Support\CustomPackage::productPayload($groups), 'config' => $config, 'prefill' => (object) $prefill, 'altarUrl' => route('altar.show'), 'loginNeeded' => ! auth('customer')->check()])
<script type="application/json" id="pkg-data">{!! json_encode($pkgData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
