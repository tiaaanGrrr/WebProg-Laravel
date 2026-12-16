@extends('layouts.admin')
@section('title', ($product->exists ? 'Edit' : 'Tambah').' Produk | '.config('toko.nama'))
@section('heading', ($product->exists ? 'Edit' : 'Tambah').' Produk')
@section('subheading', 'Informasi yang disimpan akan tampil pada koleksi toko.')
@section('content')
<form class="row g-4" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div class="col-12">@include('admin.messages')</div>
    <div class="col-lg-8">
        <div class="surface">
            <div class="mb-3"><label class="form-label" for="name">Nama produk</label><input class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255"></div>
            <div class="mb-3">
                <label class="form-label" for="category">Kategori</label>
                <input class="form-control" id="category" name="category" list="product-categories" value="{{ old('category', $product->category) }}" required maxlength="255">
                <datalist id="product-categories">@foreach(['Hio & Incense', 'Lilin Sembahyang', 'Kertas Sembahyang', 'Aksesoris Rupang', 'Minyak Sembahyang', 'Meja Altar', 'Perlengkapan Persembahan', 'Paket'] as $category)<option value="{{ $category }}">@endforeach</datalist>
                <div class="form-text">Gunakan kategori <strong>Paket</strong> untuk menampilkan produk di bagian paket beranda.</div>
            </div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea class="form-control" id="description" name="description" rows="6" required maxlength="5000">{{ old('description', $product->description) }}</textarea></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="price">Harga (Rp)</label><div class="input-group"><span class="input-group-text">Rp</span><input class="form-control" id="price" name="price" type="number" min="1" max="2147483647" step="1" value="{{ old('price', $product->price) }}" required></div></div>
                <div class="col-md-6"><label class="form-label" for="stock">Stok</label><input class="form-control" id="stock" name="stock" type="number" min="0" max="2147483647" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
            </div>
        </div>

        {{-- Profil wangi (khusus hio/dupa, boleh dikosongkan untuk produk lain) --}}
        <div class="surface mt-4">
            <h2 class="h6 font-display text-uppercase mb-1"><i class="bi bi-wind me-1 text-gold"></i>Profil Wangi</h2>
            <p class="form-text mt-0 mb-3">Khusus produk hio/dupa. Kosongkan untuk produk lain.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="aroma_family">Keluarga wangi</label>
                    <select class="form-select" id="aroma_family" name="aroma_family">
                        <option value="">Tidak ada</option>
                        @foreach(config('toko.aroma.keluarga') as $key => $family)
                            <option value="{{ $key }}" @selected(old('aroma_family', $product->aroma_family) === $key)>{{ $family['label'] }} ({{ $family['ciri'] }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="aroma_intensity">Intensitas</label>
                    <select class="form-select" id="aroma_intensity" name="aroma_intensity">
                        <option value="">—</option>
                        @foreach(config('toko.aroma.intensitas') as $level => $label)
                            <option value="{{ $level }}" @selected((int) old('aroma_intensity', $product->aroma_intensity) === $level)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="burn_minutes">Lama bakar</label>
                    <div class="input-group"><input class="form-control" id="burn_minutes" name="burn_minutes" type="number" min="1" max="600" step="1" value="{{ old('burn_minutes', $product->burn_minutes) }}"><span class="input-group-text">menit</span></div>
                </div>
                <div class="col-12">
                    <label class="form-label" for="aroma_notes">Deskripsi wangi</label>
                    <input class="form-control" id="aroma_notes" name="aroma_notes" maxlength="500" value="{{ old('aroma_notes', $product->aroma_notes) }}" placeholder="Contoh: Melati segar yang manis dan bersih, seperti taman di pagi hari.">
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="surface">
            <label class="form-label" for="image">Gambar produk</label>
            <div class="ratio ratio-1x1 rounded-4 overflow-hidden bg-paper mb-3">
                <img id="image-preview" class="object-fit-cover" src="{{ $product->exists ? $product->image_url : '' }}" alt="{{ $product->name }}" @if(! $product->exists) hidden @endif>
            </div>
            <input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" @required(!$product->exists) data-image-preview-input="#image-preview">
            <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB. {{ $product->exists ? 'Kosongkan untuk mempertahankan gambar saat ini.' : '' }}</div>
        </div>
        <div class="d-grid gap-2 mt-3">
            <button class="btn btn-primary btn-lg" type="submit"><i class="bi bi-check2 me-1"></i>Simpan Produk</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Batal</a>
        </div>
    </div>
</form>
@endsection
