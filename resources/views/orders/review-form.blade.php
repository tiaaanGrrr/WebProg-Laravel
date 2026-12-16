{{-- Form rating & ulasan: muncul setelah pesanan selesai --}}
@php
    $existing = $order->reviews->keyBy('product_id');
    $reviewable = $order->items->filter(fn ($item) => $item->product_id && $item->product);
    $starLabels = [1 => 'Sangat buruk', 2 => 'Kurang', 3 => 'Cukup', 4 => 'Bagus', 5 => 'Sangat bagus'];
@endphp
<section class="surface mt-4 no-print" id="penilaian" aria-labelledby="review-title">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <div>
            <h2 class="h5 mb-1" id="review-title"><i class="bi bi-star-half text-gold me-1"></i>{{ $existing->isNotEmpty() ? 'Penilaian Anda' : 'Beri Penilaian' }}</h2>
            <p class="small text-muted-warm mb-0">Pesanan sudah selesai. Bagikan pengalaman Anda untuk membantu pembeli lain.</p>
        </div>
        @if($existing->isNotEmpty())<span class="badge rounded-pill text-bg-success"><i class="bi bi-check2 me-1"></i>Sudah dinilai</span>@endif
    </div>

    @if(session('status'))<div class="alert alert-success small py-2 mt-3 mb-0" role="status">{{ session('status') }}</div>@endif
    @error('reviews')<div class="alert alert-danger small py-2 mt-3 mb-0" role="alert">{{ $message }}</div>@enderror

    @if($reviewable->isEmpty())
        <p class="small text-muted-warm mt-3 mb-0">Produk di pesanan ini sudah tidak tersedia di katalog, jadi tidak bisa dinilai.</p>
    @else
        <form method="POST" action="{{ route('reviews.store', $order->reference) }}" class="mt-2">
            @csrf
            @foreach($reviewable as $item)
                @php $mine = $existing->get($item->product_id); $current = (int) old('reviews.'.$item->product_id.'.rating', $mine?->rating); @endphp
                <div class="review-form__item">
                    <img src="{{ $item->product->image_url }}" alt="" width="56" height="56" loading="lazy">
                    <div>
                        <a class="fw-semibold d-block mb-1" href="{{ route('products.show', $item->product) }}">{{ $item->product_name }}</a>
                        <fieldset class="d-flex align-items-center flex-wrap gap-2 mb-2">
                            <legend class="visually-hidden">Rating untuk {{ $item->product_name }}</legend>
                            <div class="star-input">
                                @for($star = 5; $star >= 1; $star--)
                                    <input type="radio" id="r{{ $item->product_id }}-{{ $star }}" name="reviews[{{ $item->product_id }}][rating]" value="{{ $star }}" @checked($current === $star)>
                                    <label for="r{{ $item->product_id }}-{{ $star }}" title="{{ $starLabels[$star] }}"><i class="bi bi-star-fill"></i><span class="visually-hidden">{{ $star }} bintang</span></label>
                                @endfor
                            </div>
                            <span class="small text-muted-warm" data-star-caption>{{ $current ? $starLabels[$current] : 'Pilih bintang' }}</span>
                        </fieldset>
                        <textarea class="form-control form-control-sm" name="reviews[{{ $item->product_id }}][comment]" rows="2" maxlength="1000" placeholder="Ceritakan kualitas produk, wangi, atau pengemasannya (opsional)">{{ old('reviews.'.$item->product_id.'.comment', $mine?->comment) }}</textarea>
                    </div>
                </div>
            @endforeach
            <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-primary" type="submit"><i class="bi bi-send me-1"></i>{{ $existing->isNotEmpty() ? 'PERBARUI PENILAIAN' : 'KIRIM PENILAIAN' }}</button>
            </div>
        </form>
    @endif
</section>
