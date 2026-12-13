<div class="offcanvas offcanvas-end cart-panel" tabindex="-1" id="cart-panel" aria-labelledby="cart-title">
    <div class="offcanvas-header">
        <div>
            <h2 class="offcanvas-title h5 mb-1" id="cart-title"><i class="bi bi-bag me-2"></i>Keranjang Anda</h2>
            <p class="small mb-0 opacity-75">Pilihan produk tersimpan di browser ini.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup keranjang"></button>
    </div>
    <div class="offcanvas-body" data-lenis-prevent>
        <div class="text-center py-5" id="cart-empty">
            <div class="display-4 text-gold mb-3"><i class="bi bi-bag-heart"></i></div>
            <p class="text-muted-warm">Keranjang masih kosong. Pilih perlengkapan yang Anda butuhkan.</p>
            <a class="btn btn-primary btn-sm" href="{{ route('products.index') }}">Lihat Koleksi</a>
        </div>
        <div id="cart-items"></div>
    </div>
    <div class="offcanvas-footer">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold">Subtotal</span>
            <strong class="price fs-4" id="cart-subtotal">Rp 0</strong>
        </div>
        <form action="{{ route('checkout.preview') }}" method="POST" data-checkout-cart>
            @csrf
            <div data-checkout-inputs></div>
            <button class="btn btn-primary btn-shine w-100" type="submit" data-checkout-button disabled>Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <p class="small text-muted-warm mt-2 mb-1">Pesanan demo untuk tugas kuliah, pembayaran hanya simulasi.</p>
        @guest('customer')<p class="small text-muted-warm mb-1">Masuk atau daftar sebagai pembeli untuk melanjutkan checkout. Isi keranjang tetap tersimpan.</p>@endguest
        <a class="small" href="{{ route('orders.index') }}">Lihat Pesanan Saya</a>
    </div>
</div>
