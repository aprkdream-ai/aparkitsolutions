@if ($paginator->hasPages())
    <nav aria-label="{{ txt('common.pagination') }}">
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="is-disabled" aria-disabled="true"><span aria-hidden="true">‹</span><span class="visually-hidden">{{ txt('common.previous-page') }}</span></li>
            @else
                <li><a href="{{ $paginator->currentPage() === 2 ? $paginator->path() : $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ txt('common.previous-page') }}">‹</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="is-disabled"><span>{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $page === 1 ? $paginator->path() : $url }}" aria-label="Page {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ txt('common.next-page') }}">›</a></li>
            @else
                <li class="is-disabled" aria-disabled="true"><span aria-hidden="true">›</span><span class="visually-hidden">{{ txt('common.next-page') }}</span></li>
            @endif
        </ul>
    </nav>
@endif
