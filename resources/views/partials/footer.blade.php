@php $wa = 'https://wa.me/'.config('toko.whatsapp').'?text='.rawurlencode('Halo '.config('toko.nama').', saya ingin bertanya tentang produk.'); @endphp

<section class="newsletter-section pb-5 {{ request()->routeIs('home') ? 'pt-0' : 'pt-5' }}" aria-labelledby="newsletter-title">
    <div class="container-xl">
        <div class="newsletter-panel" data-reveal="zoom">
            <span class="cjk-bg" aria-hidden="true">福</span>
            <div class="row align-items-center g-4 position-relative">
                <div class="col-lg-6">
                    <span class="eyebrow eyebrow--light eyebrow--start">Kalender Lunar</span>
                    <h2 id="newsletter-title" class="h1 mt-3 mb-3">Ikuti Kabar &amp; Kalender Lunar</h2>
                    <p class="mb-0 opacity-75">Panduan tata cara doa Imlek, Ceng Beng, Thian Gong, serta penawaran eksklusif dupa &amp; lilin premium langsung di email Anda.</p>
                </div>
                <div class="col-lg-6">
                    <form class="d-flex flex-column flex-sm-row gap-2" data-newsletter>
                        <label class="visually-hidden" for="newsletter-email">Alamat email</label>
                        <input class="form-control form-control-lg" type="email" id="newsletter-email" name="email" placeholder="Masukkan alamat email Anda..." maxlength="254" autocomplete="email" required>
                        <button class="btn btn-gold btn-shine flex-shrink-0" type="submit" data-magnetic>Berlangganan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="site-footer" id="kontak">
    <div class="container-xl">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="d-inline-flex align-items-center gap-2 mb-3" href="{{ route('home') }}">
                    <span class="brand__mark"><img src="{{ asset('images/cahaya/icons/logo-nav.svg') }}" alt=""></span>
                    <span class="brand__name">{{ config('toko.nama') }}</span>
                </a>
                <p class="small">Warisan tradisi ritual Tionghoa sejak {{ config('toko.tahun_berdiri') }}. Menyediakan perlengkapan sembahyang berkualitas tinggi dan aman bagi pernapasan keluarga Anda.</p>
                <div class="d-flex gap-2 mt-3">
                    @if(config('toko.instagram'))
                        <a class="social-btn" href="{{ config('toko.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    @else
                        <button class="social-btn" type="button" aria-label="Instagram" data-demo-message="Alamat Instagram toko belum diisi (config/toko.php).">
                            <i class="bi bi-instagram"></i>
                        </button>
                    @endif
                    <a class="social-btn" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    @if(config('toko.shopee'))
                        <a class="social-btn" href="{{ config('toko.shopee') }}" target="_blank" rel="noopener" aria-label="Toko Shopee" data-bs-toggle="tooltip" title="Kunjungi toko Shopee kami"><i class="bi bi-bag-heart"></i></a>
                    @endif
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Belanja</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ route('products.index', ['category' => 'hio']) }}">Dupa Hio Cendana</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'lilin']) }}">Lilin Sembahyang</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'kertas']) }}">Kertas Sembahyang</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'aksesoris']) }}">Aksesoris Rupang</a></li>
                    <li><a href="{{ route('products.index', ['category' => 'paket']) }}">Paket Hemat</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Informasi</h3>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}#tentang-kami">Tentang Kami</a></li>
                    <li><button class="footer-text-button" type="button" data-demo-message="Halaman syarat & ketentuan belum dibuat.">Syarat &amp; Ketentuan</button></li>
                    <li><button class="footer-text-button" type="button" data-demo-message="Halaman kebijakan privasi belum dibuat.">Kebijakan Privasi</button></li>
                    <li><a href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                    <li><a href="{{ route('tracking.show') }}">Lacak Paket</a></li>
                    <li><a href="{{ route('login') }}">Admin</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h3>Butuh Bantuan?</h3>
                <ul class="list-unstyled small">
                    <li class="d-flex gap-2"><i class="bi bi-geo-alt text-gold"></i><span>{{ config('toko.alamat') }}</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-telephone text-gold"></i><span>{{ config('toko.telepon') }}</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-envelope text-gold"></i><span>{{ config('toko.email') }}</span></li>
                </ul>
                <a class="btn btn-outline-gold btn-sm mt-2" href="{{ $wa }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>Chat Admin</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-xl d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
            <p class="mb-0">&copy; {{ date('Y') }} {{ config('toko.nama') }}. Proyek tugas Web Programming — pesanan bersifat demo.</p>
            <div class="d-flex gap-2" aria-label="Metode pembayaran (contoh)">
                @foreach(['BCA', 'Mandiri', 'GoPay', 'OVO', 'QRIS'] as $pay)<span class="pay-chip">{{ $pay }}</span>@endforeach
            </div>
        </div>
    </div>
</footer>
