<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('toko.nama') }}: hio, lilin, kertas sembahyang, dan perlengkapan ritual Tionghoa berkualitas.">
    <meta name="theme-color" content="#14070a">
    <title>@yield('title', config('toko.nama').' | Perlengkapan Sembahyang')</title>
    <link rel="icon" href="{{ asset('images/cahaya/icons/logo-nav.svg') }}" type="image/svg+xml">

    {{-- Tandai bahwa JS aktif. Jika efek gagal dimuat dalam 4 detik, konten tetap ditampilkan. --}}
    <script>
        document.documentElement.classList.add('js');
        setTimeout(function () { if (!document.documentElement.classList.contains('fx-ready')) document.documentElement.classList.add('fx-failed'); }, 4000);
    </script>

    {{-- Font aksara Tionghoa (hanya karakter yang dipakai, supaya ringan) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@700&text={{ urlencode('光香烛金佛福禄寿喜吉祥平安') }}&display=swap">

    @viteReactRefresh
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-gold" style="z-index:2000" href="#main-content">Langsung ke konten</a>
    <div id="scroll-progress" aria-hidden="true"></div>

    @include('partials.header')

    <main id="main-content" class="main-offset">
        @hasSection('print_title') @include('partials.print-head') @endif
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.cart')

    <div class="toast-container position-fixed bottom-0 start-0 p-3">
        <div class="toast align-items-center rounded-4" id="site-toast" role="status" aria-live="polite" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
