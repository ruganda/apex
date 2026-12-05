@props(['paginator', 'noun' => 'results'])
@if ($paginator->total() > 0)
<div class="pager">
    <span>Showing <span class="mono">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span> of <span class="mono">{{ $paginator->total() }}</span> {{ $noun }}</span>
    {{ $paginator->onEachSide(1)->links('partials.pagination') }}
</div>
@endif
