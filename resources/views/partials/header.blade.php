@php
    $menu = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Paket', 'url' => route('products.index', ['category' => 'paket']), 'active' => request('category') === 'paket' || request()->routeIs('custom-package.*', 'altar.show'), 'children' => [
            ['label' => 'Paket Siap Beli', 'icon' => 'bi-box2-heart', 'url' => route('products.index', ['category' => 'paket'])],
            ['label' => 'Buat Paket Custom', 'icon' => 'bi-gift', 'url' => route('custom-package.index'), 'badge' => 'Hemat'],
            ['label' => 'Simulasi Altar 3D', 'icon' => 'bi-badge-3d', 'url' => route('altar.show'), 'badge' => 'Baru'],
        ]],
        // Hio, Lilin, Kertas dll. cukup lewat filter kategori di halaman Semua Produk
        ['label' => 'Semua Produk', 'url' => route('products.index'), 'active' => request()->routeIs('products.*') && request('category') !== 'paket'],
        ['label' => 'Lacak Paket', 'url' => route('tracking.show'), 'active' => request()->routeIs('tracking.show')],
        ['label' => 'Tentang', 'url' => route('home').'#tentang-kami', 'active' => false],
    ];
    $announcements = [
        'Gratis ongkir se-Jabodetabek min. belanja Rp '.number_format(config('toko.ongkir_gratis_min'), 0, ',', '.'),
        'Hio cendana 100% alami',
        'Lilin bebas jelaga hitam',
        'Paket '.config('toko.imlek.label').' sudah tersedia',
        'Garansi barang pecah diganti baru',
    ];
@endphp
<header class="site-header">
    <div class="announcement" aria-label="Pengumuman toko">
        <div class="announcement__track">
            @foreach([...$announcements, ...$announcements] as $text)<span>{{ $text }}</span>@endforeach
        </div>
    </div>

    <nav class="navbar navbar-expand-xl site-navbar" aria-label="Navigasi utama">
        <div class="container-xl">
            <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="{{ route('home') }}" aria-label="{{ config('toko.nama') }} — Beranda">
                <span class="brand__mark"><img src="{{ asset('images/cahaya/icons/logo-nav.svg') }}" alt=""></span>
                <span>
                    <span class="brand__name d-block">{{ config('toko.nama') }}</span>
                    <span class="brand__tagline">{{ config('toko.tagline') }}</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-1 gap-sm-2 ms-auto order-xl-last">
                {{-- Akun pembeli --}}
                <div class="dropdown">
                    <button class="nav-icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                        <i class="bi bi-person"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
                        @auth('customer')
                            <li><span class="dropdown-item-text small text-muted">Halo, {{ auth('customer')->user()->name }}</span></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('orders.index') }}"><i class="bi bi-bag-check me-2"></i>Pesanan Saya</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('chat.show') }}"><i class="bi bi-chat-dots me-2"></i>Chat Admin</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('customer.logout') }}" method="POST">@csrf
                                    <button class="dropdown-item rounded-3 text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Keluar Pembeli</button>
                                </form>
                            </li>
                        @else
                            <li><span class="dropdown-item-text small text-muted">Belanja lebih mudah dengan akun</span></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('customer.login') }}"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk Pembeli</a></li>
                            <li><a class="dropdown-item rounded-3" href="{{ route('customer.register') }}"><i class="bi bi-person-plus me-2"></i>Daftar</a></li>
                        @endauth
                    </ul>
                </div>

                @auth('customer')
                    <a class="nav-icon-btn" href="{{ route('chat.show') }}" aria-label="Chat dengan admin{{ ($chatUnread ?? 0) ? ', '.$chatUnread.' pesan baru' : '' }}" title="Chat dengan admin">
                        <i class="bi bi-chat-dots"></i>
                        @if($chatUnread ?? 0)<span class="cart-badge">{{ $chatUnread > 9 ? '9+' : $chatUnread }}</span>@endif
                    </a>
                @endauth
                <button class="nav-icon-btn" type="button" data-open-cart aria-label="Buka keranjang">
                    <i class="bi bi-bag"></i>
                    <span class="cart-badge d-none" data-cart-count>0</span>
                </button>

                <button class="navbar-toggler border-0 shadow-none ms-1" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="main-menu">
                <ul class="navbar-nav me-auto mb-3 mb-xl-0">
                    @foreach($menu as $item)
                        @isset($item['children'])
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ $item['label'] }}</a>
                                <ul class="dropdown-menu shadow border-0 rounded-4 p-2">
                                    @foreach($item['children'] as $child)
                                        <li><a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="{{ $child['url'] }}"><i class="bi {{ $child['icon'] }} text-gold"></i>{{ $child['label'] }}@isset($child['badge'])<span class="badge rounded-pill text-bg-danger ms-auto">{{ $child['badge'] }}</span>@endisset</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                        @endisset
                    @endforeach
                </ul>
                <form class="search-pill position-relative me-xl-3 mb-3 mb-xl-0" action="{{ route('products.index') }}" method="get" role="search">
                    <label class="visually-hidden" for="nav-search">Cari perlengkapan</label>
                    <i class="bi bi-search"></i>
                    <input class="form-control" type="search" id="nav-search" name="q" placeholder="Cari hio, lilin, paket..." maxlength="100" autocomplete="off" value="{{ request('q') }}">
                </form>
            </div>
        </div>
    </nav>
</header>
