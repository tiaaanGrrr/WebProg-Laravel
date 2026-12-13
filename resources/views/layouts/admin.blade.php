<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin | '.config('toko.nama'))</title>
    <link rel="icon" href="{{ asset('images/cahaya/icons/logo-nav.svg') }}" type="image/svg+xml">
    <script>document.documentElement.classList.add('js');setTimeout(function(){if(!document.documentElement.classList.contains('fx-ready'))document.documentElement.classList.add('fx-failed')},4000);</script>
    @viteReactRefresh
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="d-flex align-items-center gap-2 mb-4 px-2 text-decoration-none" href="{{ route('admin.dashboard') }}">
                <span class="brand__mark"><img src="{{ asset('images/cahaya/icons/logo-nav.svg') }}" alt=""></span>
                <span><span class="brand__name d-block text-white">{{ config('toko.nama') }}</span><span class="brand__tagline text-gold">Panel Admin</span></span>
            </a>
            @include('admin.navigation')
        </aside>
        <main class="admin-main" id="main-content">
            @hasSection('print_title') @include('partials.print-head') @endif
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <span class="eyebrow eyebrow--start">@yield('eyebrow', 'Pengelolaan Toko')</span>
                    <h1 class="h2 mt-2 mb-1">@yield('heading')</h1>
                    <p class="text-muted-warm mb-0 small">@yield('subheading')</p>
                </div>
                <div class="d-flex gap-2 no-print">@yield('actions')</div>
            </div>
            @yield('content')
        </main>
    </div>
    <div class="toast-container position-fixed bottom-0 start-0 p-3">
        <div class="toast rounded-4" id="site-toast" role="status" aria-live="polite"><div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button></div></div>
    </div>
</body>
</html>
