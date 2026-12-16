@php $sold = (int) ($product->sold_count ?? 0); $rank = $rank ?? null; @endphp
<article class="product-card" data-tilt="6" data-product-card data-product-id="database-{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-category="{{ $product->category }}" data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock }}" data-product-image="{{ $product->image_url }}" data-product-sold="{{ $sold }}" data-product-aroma="{{ $product->aroma_family }}">
    <div class="product-card__visual">
        <a href="{{ route('products.show', $product) }}" aria-label="Lihat detail {{ $product->name }}">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="600" height="600" loading="lazy" data-product-image-fallback>
        </a>
        <span class="product-card__badge">{{ $product->category }}</span>
        @if($rank)<span class="product-card__rank" title="Peringkat penjualan"><i class="bi bi-fire"></i> Terlaris #{{ $rank }}</span>@endif
        @if($product->stock > 0)
            <div class="product-card__quick">
                <button class="btn btn-gold btn-sm w-100" type="button" data-add-to-cart data-buy-now><i class="bi bi-lightning-charge me-1"></i>Beli Sekarang</button>
            </div>
        @endif
    </div>
    <div class="product-card__body">
        <div class="mb-1">@include('partials.rating-stars', ['avg' => $product->ratingAverage(), 'count' => $product->ratingCount()])</div>
        <h3 class="product-card__title"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        @if($product->hasAroma())@include('partials.aroma-profile', ['product' => $product, 'compact' => true])@endif
        <p class="product-card__description">{{ $product->hasAroma() && $product->aroma_notes ? $product->aroma_notes : $product->description }}</p>
        <div class="d-flex justify-content-between align-items-end mt-auto mb-3">
            <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="stock-note text-end">@if($sold > 0)<span class="d-block text-crimson fw-semibold">{{ $sold }} terjual</span>@endif Stok: {{ $product->stock }}</p>
        </div>
        <button class="btn btn-primary btn-sm w-100" type="button" data-add-to-cart @disabled($product->stock <= 0)><i class="bi bi-bag-plus me-1"></i>Tambah ke Keranjang</button>
    </div>
</article>
