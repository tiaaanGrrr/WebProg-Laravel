@extends('layouts.app')

@section('title', config('toko.nama').' | Warisan Tradisi Leluhur')
@section('body_class', 'has-hero')

@section('content')
@include('partials.preloader')

{{-- ============ HERO 3D ============ --}}
<section class="hero" id="hero" aria-labelledby="hero-title">
    {{-- Scene React Three Fiber (hiolo, hio menyala, asap, lentera) dipasang di sini oleh resources/js/three/mount.jsx --}}
    <div class="hero__canvas" data-three="hero" aria-hidden="true"></div>

    <div class="container-xl hero__content">
        <div class="row">
            <div class="col-lg-8 col-xl-7">
                <span class="hero__badge" data-hero-item><span class="dot">光</span>Warisan Tradisi Leluhur Murni</span>
                <h1 id="hero-title" data-split data-split-now>Mengantar Doa dengan <span class="text-shimmer">Cahaya</span> &amp; Keharuman Sempurna</h1>
                <p class="hero__lead" data-hero-item>Perlengkapan sembahyang premium — dari hio cendana alami hingga lilin bebas jelaga. Disiapkan dengan rasa hormat untuk kekhusyukan ibadah keluarga Anda.</p>
                <div class="d-flex flex-wrap gap-3 mt-4" data-hero-item>
                    <a class="btn btn-gold btn-lg btn-shine" href="{{ route('products.index') }}" data-magnetic>Lihat Koleksi <i class="bi bi-arrow-right ms-1"></i></a>
                    <a class="btn btn-outline-gold btn-lg" href="#paket" data-magnetic>Paket {{ explode(' ', config('toko.imlek.label'))[0] }}</a>
                </div>
                <div class="hero__stats" data-hero-item>
                    <div><strong data-count-to="{{ config('toko.tahun_berdiri') }}" data-count-from="1900" data-count-plain>{{ config('toko.tahun_berdiri') }}</strong><span>Berdiri sejak</span></div>
                    <div><strong><span data-count-to="100">100</span>%</strong><span>Bahan alami</span></div>
                    <div><strong><span data-count-to="24">24</span> Jam</strong><span>Lilin menyala</span></div>
                </div>
            </div>
        </div>
    </div>
    <span class="hero__hint d-none d-lg-block"><i class="bi bi-mouse me-1"></i>Gerakkan kursor</span>
    <a class="hero__scroll" href="#kategori"><span>Scroll</span><span class="line"></span></a>
</section>

{{-- ============ PITA BERJALAN ============ --}}
<div class="ribbon ribbon--tilt" aria-hidden="true">
    <div class="ribbon__track">
        @foreach(range(1, 2) as $loopIndex)
            @foreach([['福', 'Hio Cendana'], ['禄', 'Lilin Naga'], ['寿', 'Kertas Kim Cua'], ['喜', 'Paket Imlek'], ['吉', 'Minyak Pelita'], ['祥', 'Rupang & Altar']] as [$cjk, $text])
                <span class="ribbon__item"><span class="cjk">{{ $cjk }}</span>{{ $text }}</span>
            @endforeach
        @endforeach
    </div>
</div>

@if($errors->any() || session('status'))
    <div class="container-xl mt-5">@include('admin.messages')</div>
@endif

{{-- ============ KATEGORI ============ --}}
<section class="section" id="kategori" aria-labelledby="categories-title">
    <div class="container-xl">
        <div class="section-heading">
            <span class="eyebrow">Eksplorasi Perlengkapan</span>
            <h2 id="categories-title" data-split>Kategori Sembahyang Pilihan</h2>
            <span class="gold-rule"></span>
            <p data-reveal>Rangkaian produk terpilih yang diproduksi higienis dan sesuai tata cara ritual tradisional.</p>
        </div>
        <div class="row g-3 g-lg-4" data-reveal-stagger>
            @foreach([
                ['hio', 'category-hio.jpg', 'Hio & Incense', 'Aroma cendana & gaharu alami yang menenangkan.', '香'],
                ['lilin', 'category-lilin.jpg', 'Lilin Sembahyang', 'Hand-poured, bebas asap hitam & menyala terang.', '烛'],
                ['kertas', 'category-kertas.jpg', 'Kertas Sembahyang', 'Kertas emas, perak, dan Kim Cua berkualitas.', '金'],
                ['aksesoris', 'category-aksesoris.jpg', 'Aksesoris Rupang', 'Rupang, altar, hiolo, dan perlengkapan hias.', '佛'],
            ] as [$slug, $image, $title, $text, $cjk])
                <div class="col-6 col-lg-3">
                    <a class="category-card" href="{{ route('products.index', ['category' => $slug]) }}" data-tilt="5">
                        <img src="{{ asset('images/cahaya/'.$image) }}" alt="" width="600" height="800" loading="lazy">
                        <span class="category-card__cjk" aria-hidden="true">{{ $cjk }}</span>
                        <div class="category-card__body">
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <span class="category-card__link">Selengkapnya <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PRODUK TERLARIS ============ --}}
<section class="section pt-0" id="produk-terlaris" aria-labelledby="bestsellers-title">
    <div class="container-xl">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
            <div>
                <span class="eyebrow eyebrow--start">Paling Sering Dibeli</span>
                <h2 id="bestsellers-title" class="display-6 mt-3 mb-0" data-split>Produk Terlaris Terfavorit</h2>
            </div>
            <a class="btn btn-outline-primary" href="{{ route('products.index', ['sort' => 'terlaris']) }}" data-reveal="left">Semua Terlaris <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-3 g-lg-4" data-reveal-stagger>
            @forelse($products as $product)
                <div class="col-6 col-lg-3">@include('partials.product-card', ['product' => $product, 'rank' => (int) $product->sold_count > 0 ? $loop->iteration : null])</div>
            @empty
                <p class="text-muted-warm">Koleksi sedang diperbarui. Silakan kunjungi kembali nanti.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ HERITAGE / TENTANG ============ --}}
<section class="section heritage" id="tentang-kami" aria-labelledby="heritage-title">
    <div class="container-xl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="position-relative" data-reveal="right">
                    <div class="heritage__frame">
                        <img src="{{ asset('images/cahaya/heritage.jpg') }}" alt="Suasana toko dan altar tradisional" width="1152" height="928" loading="lazy" data-parallax="0.18">
                    </div>
                    <div class="heritage__stamp"><span>Sejak</span><strong data-count-to="{{ config('toko.tahun_berdiri') }}" data-count-from="1900" data-count-plain>{{ config('toko.tahun_berdiri') }}</strong><span>Glodok</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="eyebrow eyebrow--start">Toko Warisan Sejak {{ config('toko.tahun_berdiri') }}</span>
                <h2 id="heritage-title" class="display-6 mt-3" data-split>Menjaga Kemurnian Ritual dengan Ketulusan</h2>
                <span class="gold-rule gold-rule--start mb-4"></span>
                <p class="text-muted-warm" data-reveal>{{ config('toko.nama') }} berawal dari toko kecil di Glodok, melayani kebutuhan spiritual keluarga Tionghoa dari generasi ke generasi. Kami mengutamakan keaslian bahan demi mendukung niat mulia Anda dalam berdoa.</p>
                <div class="mt-4" data-reveal-stagger>
                    <div class="feature-step"><span class="num">1</span><div><h3>Bahan Alami Pilihan</h3><p>Hio bebas bahan kimia berbahaya, aman untuk pernapasan seluruh keluarga.</p></div></div>
                    <div class="feature-step"><span class="num">2</span><div><h3>Standar Keagamaan Tradisional</h3><p>Lilin, dupa, dan kertas diproduksi sesuai standar tradisi Tionghoa.</p></div></div>
                    <div class="feature-step"><span class="num">3</span><div><h3>Layanan Konsultasi Ritual</h3><p>Membantu menyiapkan perlengkapan Imlek, Ceng Beng, dan Thian Gong secara tepat.</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ HITUNG MUNDUR IMLEK (3D lentera) ============ --}}
<section class="section imlek" aria-labelledby="imlek-title">
    <div class="imlek__canvas" data-three="lantern" aria-hidden="true"></div>
    <div class="container-xl">
        <div class="row">
            <div class="col-lg-6">
                <span class="eyebrow eyebrow--light eyebrow--start">{{ config('toko.imlek.shio') }}</span>
                <h2 id="imlek-title" class="display-5 mt-3" data-split>Menuju <span class="text-shimmer">{{ config('toko.imlek.label') }}</span></h2>
                <p class="opacity-75 my-4" data-reveal>Siapkan altar keluarga lebih awal. Paket Imlek kami berisi hio cendana, lilin ukir naga, kertas Thian Gong, dan perlengkapan lainnya.</p>
                <div class="countdown mb-4" data-countdown="{{ config('toko.imlek.tanggal') }}" data-reveal>
                    <div class="countdown__box"><strong data-unit="days">00</strong><span>Hari</span></div>
                    <div class="countdown__box"><strong data-unit="hours">00</strong><span>Jam</span></div>
                    <div class="countdown__box"><strong data-unit="minutes">00</strong><span>Menit</span></div>
                    <div class="countdown__box"><strong data-unit="seconds">00</strong><span>Detik</span></div>
                </div>
                <a class="btn btn-gold btn-lg btn-shine" href="#paket" data-magnetic>Pesan Paket Imlek <i class="bi bi-arrow-down ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ PAKET ============ --}}
<section class="section" id="paket" aria-labelledby="bundles-title">
    <div class="container-xl">
        <div class="section-heading">
            <span class="eyebrow">Penawaran Paket</span>
            <h2 id="bundles-title" data-split>Paket Peribadatan Hemat &amp; Lengkap</h2>
            <span class="gold-rule"></span>
            <p data-reveal>Paket praktis yang disusun untuk kebutuhan ibadah harian maupun hari raya.</p>
        </div>
        <div class="row g-4">
            @forelse($bundles as $product)
                <div class="col-lg-6" data-reveal="{{ $loop->odd ? 'left' : 'right' }}">
                    <article class="bundle-card" data-product-card data-product-id="database-{{ $product->id }}" data-product-name="{{ $product->name }}" data-product-category="{{ $product->category }}" data-product-price="{{ $product->price }}" data-product-stock="{{ $product->stock }}" data-product-image="{{ $product->image_url }}">
                        <span class="ribbon-tag">HEMAT</span>
                        <a class="bundle-card__visual" href="{{ route('products.show', $product) }}" aria-label="Lihat detail {{ $product->name }}">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy" data-product-image-fallback>
                        </a>
                        <div class="bundle-card__body">
                            <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
                            <p class="small text-muted-warm">{{ $product->description }}</p>
                            <p class="stock-note mb-3"><i class="bi bi-box-seam me-1"></i>Stok: {{ $product->stock }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto gap-2 flex-wrap">
                                <p class="price fs-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <button class="btn btn-primary btn-sm btn-shine" type="button" data-add-to-cart data-buy-now>Beli Sekarang</button>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <p class="text-center text-muted-warm">Paket sedang diperbarui. Silakan lihat koleksi lainnya.</p>
            @endforelse
        </div>

        {{-- Inovasi: rakit paket sendiri & simulasi altar 3D --}}
        <div class="row g-4 mt-1">
            <div class="col-md-6" data-reveal="left">
                <a class="feature-cta" href="{{ route('custom-package.index') }}">
                    <span class="feature-cta__icon"><i class="bi bi-gift"></i></span>
                    <span><strong>Buat Paket Custom</strong><small>Pilih perlengkapan sendiri, total otomatis, hemat hingga {{ max(\App\Support\CustomPackage::tiers()) }}%.</small></span>
                    <i class="bi bi-arrow-right ms-auto"></i>
                </a>
            </div>
            <div class="col-md-6" data-reveal="right">
                <a class="feature-cta feature-cta--dark" href="{{ route('altar.show') }}">
                    <span class="feature-cta__icon"><i class="bi bi-badge-3d"></i></span>
                    <span><strong>Simulasi Altar 3D</strong><small>Lihat gambaran penataan altar sebelum membeli.</small></span>
                    <i class="bi bi-arrow-right ms-auto"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============ KEUNGGULAN ============ --}}
<section class="guarantees py-5" aria-label="Keunggulan toko">
    <div class="container-xl py-4">
        <div class="row g-4" data-reveal-stagger>
            @foreach([
                ['bi-stars', '100% Cendana Murni', 'Dupa dari kayu cendana asli tanpa parfum kimia sintetis.'],
                ['bi-shield-check', 'Bebas Jelaga Hitam', 'Lilin berkualitas tinggi, aman untuk dinding kuil & rumah.'],
                ['bi-feather', 'Kemurnian Ritual', 'Diproses dengan bersahaja demi kesempurnaan doa Anda.'],
                ['bi-truck', 'Pengiriman Aman', 'Barang pecah belah diganti baru jika rusak saat pengiriman.'],
            ] as [$icon, $title, $text])
                <div class="col-6 col-lg-3"><div class="guarantee"><div class="icon"><i class="bi {{ $icon }}"></i></div><h3>{{ $title }}</h3><p>{{ $text }}</p></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TESTIMONI ============ --}}
<section class="section" id="testimoni" aria-labelledby="testimonials-title">
    <div class="container-xl">
        <div class="section-heading">
            <span class="eyebrow">Ulasan Pelanggan</span>
            <h2 id="testimonials-title" data-split>Kepercayaan &amp; Kekhusyukan</h2>
            <span class="gold-rule"></span>
        </div>
        {{-- ⚠️ ISI SENDIRI: testimoni di bawah masih contoh dari desain. Ganti dengan ulasan asli pembeli toko. --}}
        <div class="row g-4" data-reveal-stagger>
            @foreach([
                ['customer-hendra.jpg', 'Hendra Wijaya', 'Pembina Yayasan Vihara, Jakarta', 'Sejak beralih ke dupa cendana ini, udara di vihara jadi bersih dan harum alami. Jemaat tidak lagi terganggu asap pedih di mata.'],
                ['customer-meiling.jpg', 'Meiling Tan', 'Ibu Rumah Tangga, Glodok', 'Lilin merahnya menyala bersih dan stabil. Sangat membantu kekhusyukan doa Thian Gong di altar keluarga kami.'],
                ['customer-kevin.jpg', 'Kevin Santoso', 'Praktisi Tradisi Tionghoa, Surabaya', 'Paket Ceng Beng-nya lengkap dan rapi sesuai aturan tradisi. Pengiriman ke luar kota aman dibungkus kayu tebal.'],
            ] as [$photo, $name, $role, $quote])
                <div class="col-md-4">
                    <article class="testimonial">
                        <div class="rating" aria-label="5 dari 5 bintang">@for($i = 0; $i < 5; $i++)<i class="bi bi-star-fill"></i>@endfor</div>
                        <blockquote>“{{ $quote }}”</blockquote>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('images/cahaya/'.$photo) }}" alt="{{ $name }}" width="52" height="52" loading="lazy">
                            <div><h3>{{ $name }}</h3><p>{{ $role }}</p></div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
