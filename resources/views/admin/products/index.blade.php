@extends('layouts.admin')
@section('title', 'Kelola Produk | '.config('toko.nama'))
@section('heading', 'Kelola Produk')
@section('subheading', 'Atur koleksi, harga, dan stok produk toko.')
@section('actions')<a class="btn btn-primary btn-sm" href="{{ route('admin.products.create') }}"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>@endsection
@section('content')
@include('admin.messages')
@include('admin.products.filters')
<p class="stock-note mb-2">Menampilkan {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk · Produk dengan stok 0 tidak tampil di toko.</p>
<div class="table-responsive surface p-0">
    <table class="table table-hover table-luxe mb-0">
        <caption class="visually-hidden">Daftar produk toko</caption>
        <thead><tr><th class="ps-4">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-end pe-4">Aksi</th></tr></thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td class="ps-4"><div class="d-flex align-items-center gap-3"><img class="thumb" src="{{ $product->image_url }}" alt="" width="52" height="52"><strong>{{ $product->name }}</strong></div></td>
                <td><span class="badge rounded-pill text-bg-light border">{{ $product->category }}</span></td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td><span class="{{ $product->stock <= 5 ? 'text-danger fw-bold' : '' }}">{{ $product->stock }}</span></td>
                <td class="text-end pe-4">
                    <div class="d-inline-flex gap-2">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.products.edit', $product) }}"><i class="bi bi-pencil"></i> Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm-delete>
                            @csrf @method('DELETE')<button class="btn btn-danger btn-sm" type="submit"><i class="bi bi-trash3"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center py-5 text-muted-warm">Tidak ada produk pada daftar ini. Coba kata kunci atau filter lain, atau tambahkan produk baru.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $products->onEachSide(1)->links('admin.pagination') }}
@endsection
