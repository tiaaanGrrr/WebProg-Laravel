<form class="surface row g-3 align-items-end mb-4" action="{{ route('admin.orders.index') }}" method="GET" role="search" aria-label="Cari pesanan admin">
    <div class="col-md-6"><label class="form-label small" for="o-q">Cari pesanan</label><input class="form-control" id="o-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Nomor pesanan, nama, atau nomor HP"></div>
    <div class="col-md-4"><label class="form-label small" for="o-status">Status</label><select class="form-select" id="o-status" name="status"><option value="">Semua status</option>
        @foreach(\App\Models\Order::STATUS_LABELS as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach
    </select></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill" type="submit">Cari</button><a class="btn btn-outline-secondary" href="{{ route('admin.orders.index') }}" aria-label="Reset"><i class="bi bi-arrow-counterclockwise"></i></a></div>
</form>
