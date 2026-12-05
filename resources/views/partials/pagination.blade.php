@if ($paginator->hasPages())
<nav aria-label="Pagination">
    <ul class="pagination">
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}"><a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></a></li>
        @foreach ($elements as $element)
            @if (is_string($element))
                <li class="page-item disabled"><span class="page-link">…</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}"><a class="page-link" href="{{ $url }}" @if($page == $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a></li>
                @endforeach
            @endif
        @endforeach
        <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}"><a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></a></li>
    </ul>
</nav>
@endif
