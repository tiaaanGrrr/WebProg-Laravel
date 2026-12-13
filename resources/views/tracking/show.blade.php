@extends('layouts.app')
@section('title', 'Lacak Paket | '.config('toko.nama'))
@section('content')
@include('partials.page-hero', ['eyebrow' => 'Lacak Paket', 'title' => 'Di Mana Paket Saya?', 'subtitle' => 'Masukkan nomor resi untuk melihat perjalanan paket Anda.', 'cjk' => '路'])

<section class="container-xl py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form class="surface mb-4" action="{{ route('tracking.show') }}" method="GET" role="search" data-reveal>
                <label class="form-label fw-semibold" for="resi">Nomor resi</label>
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white"><i class="bi bi-upc-scan"></i></span>
                    <input class="form-control font-monospace text-uppercase" id="resi" name="resi" value="{{ $resi }}" placeholder="Contoh: CGK123456789012" maxlength="30" required autocomplete="off">
                    <button class="btn btn-primary px-4" type="submit">LACAK</button>
                </div>
                @error('resi')<p class="text-danger small mt-2 mb-0">{{ $message }}</p>@enderror
                <p class="stock-note mt-2 mb-0">Nomor resi tersedia di halaman <a href="{{ route('orders.index') }}">Pesanan Saya</a> setelah pesanan dikirim.</p>
            </form>

            @if($resi !== '')
                @if($order)
                    <div data-reveal>@include('partials.tracking-timeline', ['order' => $order, 'public' => true])</div>
                @else
                    <div class="surface text-center py-5" data-reveal>
                        <div class="display-5 text-gold mb-3"><i class="bi bi-search"></i></div>
                        <h2 class="h5">Resi Tidak Ditemukan</h2>
                        <p class="text-muted-warm mb-0">Periksa kembali nomor resi <strong class="font-monospace">{{ $resi }}</strong>. Resi baru muncul setelah penjual menyerahkan paket ke kurir.</p>
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
