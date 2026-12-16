{{-- Profil wangi dupa/hio. $compact = versi ringkas untuk kartu produk --}}
@php $family = $product->aromaFamily(); $intensity = (int) $product->aroma_intensity; @endphp
@if($compact ?? false)
    <p class="aroma-chip" title="{{ $product->aroma_notes }}">
        <i class="bi {{ $family['icon'] ?? 'bi-flower1' }}"></i>
        <span>Wangi {{ $family['label'] ?? '' }}@if($product->aromaIntensityLabel()) · {{ $product->aromaIntensityLabel() }}@endif</span>
    </p>
@else
    <section class="aroma-profile" aria-labelledby="aroma-title">
        <h2 id="aroma-title" class="h6 font-display text-uppercase mb-3"><i class="bi bi-wind me-1 text-gold"></i>Profil Wangi</h2>
        <div class="row g-3 align-items-center">
            @if($family)
                <div class="col-sm-5">
                    <div class="aroma-profile__family">
                        <span class="aroma-profile__icon"><i class="bi {{ $family['icon'] }}"></i></span>
                        <div><strong class="d-block">{{ $family['label'] }}</strong><small>{{ $family['ciri'] }}</small></div>
                    </div>
                </div>
            @endif
            <div class="col-sm-7">
                @if($intensity)
                    <div class="d-flex align-items-center gap-2 small mb-2">
                        <span class="text-muted-warm" style="min-width: 6.5rem">Intensitas</span>
                        <span class="aroma-meter" role="img" aria-label="Intensitas {{ $product->aromaIntensityLabel() }} ({{ $intensity }} dari 3)">
                            @foreach([1, 2, 3] as $level)<span class="{{ $level <= $intensity ? 'is-on' : '' }}"></span>@endforeach
                        </span>
                        <strong>{{ $product->aromaIntensityLabel() }}</strong>
                    </div>
                @endif
                @if($product->burn_minutes)
                    <div class="d-flex gap-2 small"><span class="text-muted-warm" style="min-width: 6.5rem">Lama bakar</span><strong>± {{ $product->burn_minutes }} menit / batang</strong></div>
                @endif
            </div>
        </div>
        @if($product->aroma_notes)
            <p class="aroma-profile__notes mb-0 mt-3"><i class="bi bi-quote me-1"></i>{{ $product->aroma_notes }}</p>
        @endif
    </section>
@endif
