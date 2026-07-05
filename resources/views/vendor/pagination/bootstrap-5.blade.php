@if ($paginator->hasPages())
<nav aria-label="Pagination" class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-1">

    {{-- Info --}}
    <small style="color:var(--muted)">
        Menampilkan
        <span style="color:var(--text);font-weight:600">{{ $paginator->firstItem() }}</span>
        &ndash;
        <span style="color:var(--text);font-weight:600">{{ $paginator->lastItem() }}</span>
        dari
        <span style="color:var(--text);font-weight:600">{{ number_format($paginator->total()) }}</span>
        data
    </small>

    {{-- Page buttons --}}
    <ul class="pagination mb-0" style="gap:4px;flex-wrap:wrap">

        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link" style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">
                    <i class="bi bi-chevron-left"></i>
                </span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-item disabled">
                    <span class="page-link" style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">…</span>
                </li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="page-item active">
                            <span class="page-link"
                                  style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px;
                                         background:var(--primary);border-color:var(--primary);color:#fff;font-weight:600">
                                {{ $page }}
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}"
                               style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">
                                {{ $page }}
                            </a>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                   style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link" style="font-size:0.82rem;padding:0.3rem 0.65rem;border-radius:6px">
                    <i class="bi bi-chevron-right"></i>
                </span>
            </li>
        @endif

    </ul>
</nav>
@endif
