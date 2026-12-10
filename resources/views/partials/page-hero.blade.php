{{-- Banner gelap untuk halaman dalam. Parameter: $eyebrow, $title, $subtitle (opsional), $crumbs (opsional: [label => url|null]) --}}
<section class="page-hero">
    <span class="page-hero__cjk" aria-hidden="true">{{ $cjk ?? '福' }}</span>
    <div class="container-xl">
        <span class="eyebrow eyebrow--light">{{ $eyebrow }}</span>
        <h1 data-split data-split-now>{{ $title }}</h1>
        @isset($subtitle)<p>{!! $subtitle !!}</p>@endisset
        @isset($crumbs)
            <nav aria-label="Jejak navigasi">
                <ol class="breadcrumb">
                    @foreach($crumbs as $label => $url)
                        @if($url)<li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                        @else<li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>@endif
                    @endforeach
                </ol>
            </nav>
        @endisset
    </div>
</section>
