@extends('layouts.app')
@section('title', $product->name.' | '.config('toko.nama'))
@section('content')
<section class="container-xl pt-5 pb-5">
    <nav aria-label="Jejak navigasi" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Koleksi</a></li>
            <li class="breadcrumb-item active text-truncate" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <article class="row g-5 align-items-start" data-product-card data-product-id="database-{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-category="{{ $product->category }}" data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock }}" data-product-image="{{ $product->image_url }}">
        <div class="col-lg-6" data-reveal="left">
            {{-- Gambar bisa di-zoom mengikuti kursor --}}
            <div class="product-gallery" onmousemove="const r=this.getBoundingClientRect();this.style.setProperty('--zx',((event.clientX-r.left)/r.width*100)+'%');this.style.setProperty('--zy',((event.clientY-r.top)/r.height*100)+'%')">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="1024" height="1024" fetchpriority="high" data-product-image-fallback>
            </div>
        </div>
        <div class="col-lg-6" data-reveal="right">
            <a class="eyebrow eyebrow--start text-decoration-none" href="{{ route('products.index', ['category' => $product->category]) }}">{{ $product->category }}</a>
            <h1 class="display-6 mt-3">{{ $product->name }}</h1>
            <a class="d-inline-block mb-3 text-decoration-none" href="#ulasan">@include('partials.rating-stars', ['avg' => $product->ratingAverage(), 'count' => $product->ratingCount()])</a>
            <p class="price display-6 mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="stock-note mb-4">
                @if($product->stock > 0)<i class="bi bi-check-circle-fill text-success me-1"></i>Stok tersedia: {{ $product->stock }}@else<i class="bi bi-x-circle-fill text-danger me-1"></i>Stok habis @endif
                @if((int) $product->sold_count > 0)<span class="ms-2"><i class="bi bi-fire text-crimson me-1"></i>{{ (int) $product->sold_count }} terjual</span>@endif
            </p>

            <div class="border-top border-bottom py-4 mb-4">
                <h2 class="h6 font-display text-uppercase">Deskripsi Produk</h2>
                <p class="text-muted-warm mb-0" style="white-space: pre-wrap">{{ $product->description }}</p>
                @if($product->hasAroma())<div class="mt-4">@include('partials.aroma-profile', ['product' => $product])</div>@endif
            </div>

            @if($product->stock > 0)
                <label class="form-label" for="product-quantity">Jumlah</label>
                <div class="input-group qty-input mb-2">
                    <button class="btn btn-outline-secondary" type="button" data-qty-step="-1" aria-label="Kurangi jumlah"><i class="bi bi-dash"></i></button>
                    <input class="form-control" id="product-quantity" data-product-quantity type="number" value="1" min="1" max="{{ min(99, $product->stock) }}" step="1" inputmode="numeric" required aria-describedby="quantity-hint">
                    <button class="btn btn-outline-secondary" type="button" data-qty-step="1" aria-label="Tambah jumlah"><i class="bi bi-plus"></i></button>
                </div>
                <p class="stock-note mb-4" id="quantity-hint">Maksimal {{ min(99, $product->stock) }} unit per produk dalam keranjang.</p>
                <div class="d-flex flex-wrap gap-3">
                    <button class="btn btn-primary btn-lg btn-shine" type="button" data-add-to-cart data-magnetic><i class="bi bi-bag-plus me-2"></i>Tambah ke Keranjang</button>
                    <button class="btn btn-gold btn-lg" type="button" data-add-to-cart data-buy-now data-magnetic>Beli Sekarang</button>
                </div>
            @else
                <button class="btn btn-secondary btn-lg" type="button" disabled>STOK HABIS</button>
            @endif

            <div class="row g-2 mt-4">
                <div class="col-4"><div class="info-tile text-center"><i class="bi bi-truck d-block mb-1"></i>Kirim aman</div></div>
                <div class="col-4"><div class="info-tile text-center"><i class="bi bi-patch-check d-block mb-1"></i>Bahan asli</div></div>
                <div class="col-4"><div class="info-tile text-center"><i class="bi bi-chat-heart d-block mb-1"></i>Konsultasi ritual</div></div>
            </div>
            <a class="d-inline-block mt-4 small" href="{{ route('products.index') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke koleksi</a>
        </div>
    </article>

    @include('products.reviews', ['product' => $product, 'reviews' => $reviews, 'breakdown' => $ratingBreakdown])

    @if($relatedProducts->isNotEmpty())
        <section class="pt-5 mt-5 border-top" aria-labelledby="related-title">
            <div class="section-heading mb-4">
                <span class="eyebrow">Lengkapi Perlengkapan Anda</span>
                <h2 id="related-title" data-split>Produk Sejenis</h2>
            </div>
            <div class="row g-3 g-lg-4" data-reveal-stagger>
                @foreach($relatedProducts as $relatedProduct)
                    <div class="col-6 col-lg-3">@include('partials.product-card', ['product' => $relatedProduct])</div>
                @endforeach
            </div>
        </section>
    @endif
</section>
@endsection
