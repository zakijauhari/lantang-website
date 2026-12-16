@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="pager-item is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&larr; Sebelumnya</a>
        @endif

        <div class="pager-pages">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pager-item is-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pager-item is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya &rarr;</a>
        @else
            <span class="pager-item is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
        @endif

        <p class="pager-info">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
    </nav>
@endif
