{{-- Bintang rating. $avg (float|null), $count (int), $size: 'sm' | 'lg' --}}
@php $avg = $avg ?? null; $count = (int) ($count ?? 0); @endphp
@if($avg === null)
    <div class="rating rating--empty {{ ($size ?? '') === 'lg' ? 'rating--lg' : '' }}" aria-label="Belum ada ulasan">
        @for($i = 1; $i <= 5; $i++)<i class="bi bi-star"></i>@endfor
        <span class="rating__text">Belum ada ulasan</span>
    </div>
@else
    <div class="rating {{ ($size ?? '') === 'lg' ? 'rating--lg' : '' }}" aria-label="Rating {{ number_format($avg, 1, ',', '.') }} dari 5, {{ $count }} ulasan">
        @for($i = 1; $i <= 5; $i++)
            <i class="bi {{ $avg >= $i - 0.25 ? 'bi-star-fill' : ($avg >= $i - 0.75 ? 'bi-star-half' : 'bi-star') }}"></i>
        @endfor
        <span class="rating__text"><strong>{{ number_format($avg, 1, ',', '.') }}</strong> ({{ $count }})</span>
    </div>
@endif
