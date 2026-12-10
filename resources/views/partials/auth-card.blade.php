{{-- Kartu autentikasi dua kolom. Isi form lewat $slot (@component) --}}
<section class="container-xl py-5 my-lg-4">
    <div class="row g-0 surface p-0 overflow-hidden mx-auto" style="max-width: 1040px" data-reveal="zoom">
        <div class="col-lg-6 auth-art d-none d-lg-flex" style="min-height: 560px">
            <img src="{{ asset('images/cahaya/'.($image ?? 'heritage.jpg')) }}" alt="">
            <span class="eyebrow eyebrow--light eyebrow--start">{{ config('toko.nama') }}</span>
            <h2 class="mt-3">{{ $artTitle ?? 'Doa yang khusyuk dimulai dari persiapan yang tulus.' }}</h2>
            <p class="opacity-75 mb-0">{{ $artText ?? 'Simpan riwayat belanja dan checkout lebih cepat.' }}</p>
        </div>
        <div class="col-lg-6 p-4 p-md-5">
            <span class="eyebrow eyebrow--start">{{ $eyebrow }}</span>
            <h1 class="display-6 mt-3 mb-2">{{ $title }}</h1>
            <p class="text-muted-warm mb-4">{{ $subtitle }}</p>
            {{ $slot }}
        </div>
    </div>
</section>
