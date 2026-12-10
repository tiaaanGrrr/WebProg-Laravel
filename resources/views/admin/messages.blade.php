@if(session('status'))
    <div class="alert alert-success border-0 rounded-4 d-flex gap-2 align-items-start" role="status"><i class="bi bi-check-circle-fill"></i><div>{{ session('status') }}</div></div>
@endif
@if($errors->any())
    <div class="alert alert-danger border-0 rounded-4" role="alert">
        <p class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>Periksa kembali isian berikut:</p>
        <ul class="mb-0 small">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
