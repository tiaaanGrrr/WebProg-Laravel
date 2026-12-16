<nav class="nav flex-column gap-1" aria-label="Navigasi admin">
    @foreach([
        ['admin.dashboard', 'admin.dashboard', 'bi-grid-1x2', 'Dashboard'],
        ['admin.products.index', 'admin.products.*', 'bi-box-seam', 'Kelola Produk'],
        ['admin.orders.index', 'admin.orders.*', 'bi-receipt', 'Pesanan Masuk'],
        ['admin.chat.index', 'admin.chat.*', 'bi-chat-dots', 'Chat Pembeli'],
        ['admin.reviews.index', 'admin.reviews.*', 'bi-star-half', 'Ulasan'],
        ['admin.reports.orders', 'admin.reports.*', 'bi-graph-up-arrow', 'Laporan'],
    ] as [$route, $pattern, $icon, $label])
        <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif><i class="bi {{ $icon }}"></i>{{ $label }}@if($route === 'admin.chat.index' && ($adminChatUnread ?? 0))<span class="chat-unread-dot ms-auto" aria-label="{{ $adminChatUnread }} pesan belum dibaca">{{ $adminChatUnread > 99 ? '99+' : $adminChatUnread }}</span>@endif</a>
    @endforeach
    <hr class="border-secondary my-3">
    <a class="nav-link" href="{{ route('products.index') }}" target="_blank"><i class="bi bi-shop"></i>Lihat Katalog</a>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf
        <button class="nav-link w-100 text-start bg-transparent border-0" type="submit"><i class="bi bi-box-arrow-left"></i>Keluar</button>
    </form>
</nav>
