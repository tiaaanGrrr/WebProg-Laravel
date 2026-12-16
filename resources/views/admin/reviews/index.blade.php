@extends('layouts.admin')
@section('title', 'Ulasan Produk | '.config('toko.nama'))
@section('heading', 'Ulasan Produk')
@section('subheading', 'Rating dari pembeli yang pesanannya sudah selesai. Hapus ulasan yang tidak pantas.')
@section('content')
@include('admin.messages')
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3"><div class="surface"><span class="small text-muted-warm">Rata-rata rating</span><div class="h3 mb-0">{{ $average ? number_format($average, 1, ',', '.') : '–' }} <i class="bi bi-star-fill text-gold fs-5"></i></div></div></div>
    <div class="col-sm-6 col-lg-3"><div class="surface"><span class="small text-muted-warm">Total ulasan</span><div class="h3 mb-0">{{ $total }}</div></div></div>
    <div class="col-lg-6 d-flex align-items-end">
        <div class="d-flex flex-wrap gap-1" aria-label="Filter bintang">
            <a class="btn btn-sm {{ request('bintang') ? 'btn-outline-primary' : 'btn-primary' }}" href="{{ route('admin.reviews.index') }}">Semua</a>
            @for($s = 5; $s >= 1; $s--)
                <a class="btn btn-sm {{ (int) request('bintang') === $s ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('admin.reviews.index', ['bintang' => $s]) }}">{{ $s }} <i class="bi bi-star-fill"></i></a>
            @endfor
        </div>
    </div>
</div>
<div class="table-responsive surface p-0">
    <table class="table table-hover table-luxe mb-0 align-middle">
        <caption class="visually-hidden">Daftar ulasan produk</caption>
        <thead><tr><th class="ps-4">Produk</th><th>Rating</th><th>Ulasan</th><th>Pembeli</th><th>Tanggal</th><th class="pe-4"></th></tr></thead>
        <tbody>@forelse($reviews as $review)
            <tr>
                <td class="ps-4"><a class="fw-semibold" href="{{ route('products.show', $review->product_id) }}#ulasan" target="_blank">{{ $review->product?->name }}</a><span class="d-block small text-muted-warm">{{ $review->order?->reference }}</span></td>
                <td class="text-nowrap"><span class="rating">@for($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor</span></td>
                <td class="small" style="max-width: 320px">{{ $review->comment ? \Illuminate\Support\Str::limit($review->comment, 160) : '—' }}</td>
                <td class="small">{{ $review->user?->name }}</td>
                <td class="small text-nowrap">{{ $review->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                <td class="pe-4 text-end">
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm-delete="Hapus ulasan ini? Rating produk akan dihitung ulang.">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm btn-icon-delete" type="submit" aria-label="Hapus ulasan" title="Hapus ulasan"><i class="bi bi-trash3"></i></button>
                    </form>
                </td>
            </tr>
        @empty<tr><td colspan="6" class="text-center py-5 text-muted-warm">Belum ada ulasan{{ request('bintang') ? ' dengan '.request('bintang').' bintang' : '' }}.</td></tr>@endforelse</tbody>
    </table>
</div>
{{ $reviews->onEachSide(1)->links('admin.pagination') }}
@endsection
