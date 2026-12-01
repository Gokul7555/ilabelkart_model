@if ($paginator->hasPages())
    <div class="pager">
        <span class="xs muted grow">@lang('marketplace::app.common.showing', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()])</span>

        @if ($paginator->previousPageUrl())
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.common.previous')</a>
        @endif

        @if ($paginator->nextPageUrl())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.common.next')</a>
        @endif
    </div>
@endif
