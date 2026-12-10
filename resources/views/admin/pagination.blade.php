@if($paginator->hasPages())
    <nav class="mt-4" aria-label="Navigasi halaman">
        <ul class="pagination justify-content-center flex-wrap gap-1">
            @if($paginator->onFirstPage())
                <li class="page-item disabled"><span class="page-link rounded-pill" aria-disabled="true">Sebelumnya</span></li>
            @else
                <li class="page-item"><a class="page-link rounded-pill" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a></li>
            @endif
            @foreach($elements as $element)
                @if(is_string($element))<li class="page-item disabled"><span class="page-link rounded-pill" aria-hidden="true">{{ $element }}</span></li>@endif
                @if(is_array($element))
                    @foreach($element as $page => $url)
                        @if($page === $paginator->currentPage())
                            <li class="page-item active"><span class="page-link rounded-pill" aria-current="page" aria-label="Halaman {{ $page }}">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link rounded-pill" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach
            @if($paginator->hasMorePages())
                <li class="page-item"><a class="page-link rounded-pill" href="{{ $paginator->nextPageUrl() }}" rel="next">Selanjutnya</a></li>
            @else
                <li class="page-item disabled"><span class="page-link rounded-pill" aria-disabled="true">Selanjutnya</span></li>
            @endif
        </ul>
    </nav>
@endif
