@props(['page' => 1, 'totalPages' => 1, 'baseUrl' => '#'])

@if ($totalPages > 1)
    <nav class="pagination" aria-label="Paginasi">
        <div class="pagination-inner">
            @if ($page > 1)
                <a class="page-btn" href="{{ $baseUrl }}?page={{ $page - 1 }}" rel="prev">← Sebelumnya</a>
            @else
                <span class="page-btn is-disabled" aria-disabled="true">← Sebelumnya</span>
            @endif

            <div class="page-numbers" aria-label="Nomor halaman">
                @for ($i = 1; $i <= $totalPages; $i++)
                    @if ($i === $page)
                        <span class="page-num is-current" aria-current="page">{{ $i }}</span>
                    @else
                        <a class="page-num" href="{{ $baseUrl }}?page={{ $i }}">{{ $i }}</a>
                    @endif
                @endfor
            </div>

            @if ($page < $totalPages)
                <a class="page-btn" href="{{ $baseUrl }}?page={{ $page + 1 }}" rel="next">Berikutnya →</a>
            @else
                <span class="page-btn is-disabled" aria-disabled="true">Berikutnya →</span>
            @endif
        </div>
        <p class="pagination-info">Halaman {{ $page }} dari {{ $totalPages }}</p>
    </nav>
@endif