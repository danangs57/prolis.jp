@if ($paginator->hasPages())
    <ul class="pagination">
        @if ($paginator->onFirstPage())
            <li class="page-item link disabled" aria-disabled="true"><span
                    class="page-link">&laquo;</span></li>
        @else
            <li class="page-item link"><a class="page-link"
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev">&laquo;</a></li>
            @if ($paginator->currentPage() > 2)
                <li class="page-item link"><a class="page-link"
                        href="{{ $paginator->url(1) }}" rel="first">1</a>
                </li>
            @endif
        @endif
        @if ($paginator->currentPage() > 3)
            <li class="page-item between" aria-disabled="true"><span
                    class="page-link">...</span></li>
        @endif
        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if (
                        $page >= $paginator->currentPage() - 1 &&
                            $page <= $paginator->currentPage() + 1)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item link active"
                                aria-current="page">
                                <span
                                    class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item link"><a class="page-link"
                                    href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @elseif (
                        $page == $paginator->currentPage() - 3 ||
                            $page == $paginator->currentPage() + 3)
                        <li class="page-item link disabled"
                            aria-disabled="true">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->currentPage() + 2 < $paginator->lastPage())
            <li class="page-item between" aria-disabled="true"><span
                    class="page-link">...</span></li>
        @endif
        @if ($paginator->currentPage() + 1 < $paginator->lastPage())
            <li class="page-item link"><a class="page-link"
                    href="{{ $paginator->url($paginator->lastPage()) }}"
                    rel="last">{{ $paginator->lastPage() }}</a></li>
        @endif
        @if ($paginator->hasMorePages())
            <li class="page-item link"><a class="page-link"
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next">&raquo;</a></li>
        @else
            <li class="page-item link disabled" aria-disabled="true"><span
                    class="page-link">&raquo;</span></li>
        @endif
    </ul>
@endif
