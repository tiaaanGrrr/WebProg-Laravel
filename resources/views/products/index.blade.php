@extends('layouts.app')

@section('title', 'Katalog Produk | '.config('toko.nama'))

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Koleksi Perlengkapan',
    'title' => 'Katalog Sembahyang',
    'subtitle' => 'Pilihan dupa, lilin, kertas sembahyang, dan sarana puja untuk kebutuhan Anda.',
    'crumbs' => ['Beranda' => route('home'), 'Katalog' => null],
    'cjk' => '香',
])

<section aria-labelledby="catalog-title" data-catalog>
    <h2 id="catalog-title" class="visually-hidden">Daftar produk</h2>
    <div class="catalog-toolbar">
        <div class="container-xl d-flex flex-column flex-lg-row gap-3 align-items-lg-center justify-content-between">
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori">
                @foreach(['' => 'Semua', 'hio' => 'Hio & Dupa', 'lilin' => 'Lilin', 'kertas' => 'Kertas', 'aksesoris' => 'Aksesoris', 'minyak' => 'Minyak', 'paket' => 'Paket'] as $value => $label)
                    <button class="filter-chip" type="button" data-filter-category="{{ $value }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="d-flex gap-2 catalog-tools">
                <div class="search-pill position-relative flex-grow-1 min-w-0">
                    <label class="visually-hidden" for="catalog-search">Cari produk</label>
                    <i class="bi bi-search"></i>
                    <input class="form-control" type="search" id="catalog-search" placeholder="Cari produk..." data-catalog-search maxlength="100">
                </div>
                <label class="visually-hidden" for="catalog-sort">Urutkan</label>
                <select class="form-select rounded-pill" id="catalog-sort" data-catalog-sort>
                    <option value="terbaru">Terbaru</option>
                    <option value="terlaris">Terlaris</option>
                    <option value="termurah">Harga terendah</option>
                    <option value="termahal">Harga tertinggi</option>
                </select>
            </div>
        </div>
    </div>

    <div class="container-xl pt-4">
        <div class="aroma-filter" data-aroma-filter>
            <span class="aroma-filter__label"><i class="bi bi-wind me-1"></i>Pilih dupa berdasarkan wangi</span>
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter wangi dupa">
                <button class="filter-chip filter-chip--sm" type="button" data-filter-aroma="">Semua wangi</button>
                @foreach(config('toko.aroma.keluarga') as $key => $family)
                    <button class="filter-chip filter-chip--sm" type="button" data-filter-aroma="{{ $key }}" title="{{ $family['ciri'] }}"><i class="bi {{ $family['icon'] }} me-1"></i>{{ $family['label'] }}</button>
                @endforeach
            </div>
        </div>
    </div>

    <div class="container-xl py-5">
        @include('admin.messages')
        <p class="small text-muted-warm mb-4" data-catalog-summary aria-live="polite">{{ $products->count() }} produk tersedia</p>
        <div class="row g-3 g-lg-4" data-catalog-grid>
            @foreach($products as $product)
                <div class="col-6 col-md-4 col-xl-3" data-catalog-item data-order="{{ $loop->index }}" data-reveal="up" data-delay="{{ ($loop->index % 4) * 0.08 }}">
                    @include('partials.product-card', ['product' => $product, 'rank' => $ranks[$product->id] ?? null])
                </div>
            @endforeach
        </div>
        <div class="text-center py-5" data-catalog-empty @if($products->isNotEmpty()) hidden @endif>
            <div class="display-4 text-gold mb-3"><i class="bi bi-search-heart"></i></div>
            <h2 class="h4">Produk belum tersedia</h2>
            <p class="text-muted-warm" data-empty-message>Koleksi sedang diperbarui. Silakan kunjungi kembali nanti.</p>
            <button class="btn btn-outline-primary" type="button" data-reset-filters>Reset Pencarian</button>
        </div>
    </div>
</section>
@endsection
