{{-- Ulasan pembeli di halaman detail produk --}}
@php $avg = $product->ratingAverage(); $count = $product->ratingCount(); @endphp
<section class="pt-5 mt-5 border-top" id="ulasan" aria-labelledby="reviews-title">
    <div class="section-heading mb-4">
        <span class="eyebrow">Kata Pembeli</span>
        <h2 id="reviews-title">Rating &amp; Ulasan</h2>
    </div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="surface review-summary">
                @if($avg !== null)
                    <div class="d-flex align-items-end gap-2 mb-1"><span class="review-summary__score">{{ number_format($avg, 1, ',', '.') }}</span><span class="text-muted-warm mb-2">/ 5</span></div>
                    @include('partials.rating-stars', ['avg' => $avg, 'count' => $count, 'size' => 'lg'])
                    <p class="small text-muted-warm mt-2 mb-3">Dari {{ $count }} ulasan pembeli terverifikasi</p>
                    @foreach($breakdown as $star => $total)
                        <div class="review-bar">
                            <span>{{ $star }} <i class="bi bi-star-fill"></i></span>
                            <div class="review-bar__track"><div class="review-bar__fill" style="width: {{ $count ? round($total / $count * 100) : 0 }}%"></div></div>
                            <span class="text-muted-warm">{{ $total }}</span>
                        </div>
                    @endforeach
                @else
                    <p class="mb-1 fw-semibold">Belum ada ulasan</p>
                    <p class="small text-muted-warm mb-0">Ulasan hanya bisa ditulis oleh pembeli yang pesanannya sudah selesai.</p>
                @endif
            </div>
        </div>
        <div class="col-lg-8">
            @forelse($reviews as $review)
                <article class="review-item">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="review-item__avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($review->user?->name ?? 'P', 0, 1)) }}</span>
                            <div>
                                <strong class="d-block small">{{ $review->maskedName() }}</strong>
                                <span class="review-item__verified"><i class="bi bi-patch-check-fill"></i> Pembelian terverifikasi</span>
                            </div>
                        </div>
                        <time class="small text-muted-warm" datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</time>
                    </div>
                    <div class="rating my-2" aria-label="{{ $review->rating }} dari 5 bintang">@for($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor</div>
                    @if($review->comment)<p class="mb-0" style="white-space: pre-line">{{ $review->comment }}</p>@endif
                </article>
            @empty
                <div class="surface text-center text-muted-warm py-5"><i class="bi bi-chat-square-heart display-6 d-block mb-2 text-gold"></i>Jadilah yang pertama memberi ulasan setelah pesanan Anda selesai.</div>
            @endforelse
        </div>
    </div>
</section>
