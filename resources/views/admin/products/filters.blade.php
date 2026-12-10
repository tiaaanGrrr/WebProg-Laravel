<form class="surface row g-3 align-items-end mb-4" action="{{ route('admin.products.index') }}" method="GET" role="search" aria-label="Cari produk admin">
    <div class="col-md-4"><label class="form-label small" for="f-q">Cari produk</label><input class="form-control" id="f-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Nama atau deskripsi produk"></div>
    <div class="col-md-3"><label class="form-label small" for="f-category">Kategori</label><select class="form-select" id="f-category" name="category"><option value="">Semua kategori</option>
        @if(($filters['category'] ?? '') !== '' && !$categories->contains($filters['category']))<option value="{{ $filters['category'] }}" selected>{{ $filters['category'] }}</option>@endif
        @foreach($categories as $category)<option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>@endforeach
    </select></div>
    <div class="col-md-3"><label class="form-label small" for="f-stock">Kondisi stok</label><select class="form-select" id="f-stock" name="stock"><option value="">Semua stok</option>
        @foreach(['tersedia' => 'Tersedia (stok > 0)', 'menipis' => 'Menipis (stok 1–5)', 'habis' => 'Habis (stok 0)'] as $value => $label)<option value="{{ $value }}" @selected(($filters['stock'] ?? '') === $value)>{{ $label }}</option>@endforeach
    </select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill" type="submit">Cari</button><a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}" aria-label="Reset"><i class="bi bi-arrow-counterclockwise"></i></a></div>
</form>
