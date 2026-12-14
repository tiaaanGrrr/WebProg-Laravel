@extends('layouts.app')
@section('title', 'Simulasi Altar 3D | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Virtual Prayer Setup',
    'title' => 'Simulasi Altar 3D',
    'subtitle' => 'Pilih meja altar, hiolo, hio, lilin, dan tempat persembahan, lalu lihat gambaran penataannya sebelum membeli.',
    'cjk' => '敬',
    'crumbs' => ['Beranda' => route('home'), 'Simulasi Altar' => null],
])

<section class="container-xl py-5" data-altar>
    <div class="row g-4">
        <div class="col-lg-7">
          {{-- Tampilan 3D + tombol contoh menempel bersama saat halaman di-scroll --}}
          <div class="altar-sticky">
            <div class="altar-stage-wrap">
                <div class="altar-stage" data-three="altar" data-lenis-prevent role="img" aria-label="Tampilan 3D penataan altar sesuai pilihan Anda">
                    <p class="altar-stage__fallback"><i class="bi bi-badge-3d me-1"></i>Browser ini tidak mendukung tampilan 3D. Pilihan Anda tetap bisa dijadikan paket.</p>
                </div>
                <div class="altar-toolbar">
                    <button class="btn btn-sm" type="button" data-altar-rotate aria-pressed="false"><i class="bi bi-arrow-repeat"></i><span class="d-none d-sm-inline ms-1">Putar</span></button>
                    <button class="btn btn-sm" type="button" data-altar-reset><i class="bi bi-camera-video"></i><span class="d-none d-sm-inline ms-1">Reset</span></button>
                    <button class="btn btn-sm" type="button" data-altar-snapshot><i class="bi bi-download"></i><span class="d-none d-sm-inline ms-1">Unduh Gambar</span></button>
                </div>
                <p class="altar-hint"><i class="bi bi-hand-index me-1"></i>Geser untuk memutar · scroll / cubit untuk zoom</p>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3" aria-label="Contoh penataan">
                <span class="small text-muted-warm align-self-center me-1">Contoh:</span>
                <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" data-altar-preset="harian">Altar Harian Sederhana</button>
                <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" data-altar-preset="imlek">Altar Imlek Lengkap</button>
                <button class="btn btn-sm btn-outline-secondary rounded-pill" type="button" data-altar-preset="kosong">Kosongkan</button>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
            <form class="surface altar-panel" data-altar-form>
                <h2 class="h5 mb-3"><i class="bi bi-sliders me-2 text-gold"></i>Atur Perlengkapan</h2>
                @foreach($groups as $group)
                    @php $multi = $group['key'] === 'persembahan'; @endphp
                    <fieldset class="altar-slot" data-altar-slot="{{ $group['key'] }}">
                        <legend><i class="bi {{ $group['need']['icon'] }} me-1"></i>{{ $group['need']['label'] }}@if($multi) <small class="text-muted-warm fw-normal">(boleh lebih dari satu)</small>@endif</legend>
                        <div class="altar-choices">
                            @unless($multi)
                                <label class="altar-choice">
                                    <input type="radio" name="{{ $group['key'] }}" value="" checked>
                                    <span class="altar-choice__none"><i class="bi bi-slash-circle"></i></span>
                                    <span class="altar-choice__text">{{ $group['key'] === 'meja' ? 'Meja biasa' : 'Tidak pakai' }}</span>
                                </label>
                            @endunless
                            @foreach($group['products'] as $product)
                                <label class="altar-choice">
                                    <input type="{{ $multi ? 'checkbox' : 'radio' }}" name="{{ $group['key'] }}{{ $multi ? '[]' : '' }}" value="{{ $product->id }}">
                                    <img src="{{ $product->image_url }}" alt="" width="44" height="44" loading="lazy">
                                    <span class="altar-choice__text">{{ $product->name }}<small>Rp {{ number_format($product->price, 0, ',', '.') }}</small></span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach

                <div class="altar-summary">
                    <div class="d-flex justify-content-between small"><span>Harga satuan (<span data-altar-count>0</span> barang)</span><span data-altar-subtotal>Rp 0</span></div>
                    <div class="d-flex justify-content-between fw-semibold mt-1"><span>Jika dibeli sebagai paket</span><span class="text-crimson" data-altar-total>Rp 0</span></div>
                    <p class="small mb-0 mt-1" data-altar-note></p>
                </div>
                <a class="btn btn-primary w-100 btn-shine mt-3" href="{{ route('custom-package.index') }}" data-altar-package><i class="bi bi-gift me-1"></i>Jadikan Paket Custom</a>
                <button class="btn btn-outline-secondary w-100 mt-2" type="button" data-altar-cart><i class="bi bi-bag-plus me-1"></i>Masukkan Semua ke Keranjang</button>
            </form>
        </div>
    </div>
</section>

@php($altarData = ['groups' => \App\Support\CustomPackage::productPayload($groups), 'config' => $config, 'packageUrl' => route('custom-package.index'), 'pilih' => request('pilih')])
<script type="application/json" id="altar-data">{!! json_encode($altarData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
