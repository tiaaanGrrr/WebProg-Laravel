<article class="product-card" data-tilt="6" data-product-card data-product-id="database-{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-category="{{ $product->category }}" data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock }}" data-product-image="{{ $product->image_url }}">
    <div class="product-card__visual">
        <a href="{{ route('products.show', $product) }}" aria-label="Lihat detail {{ $product->name }}">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" width="600" height="600" loading="lazy" data-product-image-fallback>
        </a>
        <span class="product-card__badge">{{ $product->category }}</span>
        @if($product->stock > 0)
            <div class="product-card__quick">
                <button class="btn btn-gold btn-sm w-100" type="button" data-add-to-cart data-buy-now><i class="bi bi-lightning-charge me-1"></i>Beli Sekarang</button>
            </div>
        @endif
    </div>
    <div class="product-card__body">
        <div class="rating mb-1" aria-label="Rating 5 dari 5"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
        <h3 class="product-card__title"><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <p class="product-card__description">{{ $product->description }}</p>
        <div class="d-flex justify-content-between align-items-end mt-auto mb-3">
            <p class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="stock-note">Stok: {{ $product->stock }}</p>
        </div>
        <button class="btn btn-primary btn-sm w-100" type="button" data-add-to-cart @disabled($product->stock <= 0)><i class="bi bi-bag-plus me-1"></i>Tambah ke Keranjang</button>
    </div>
</article>
