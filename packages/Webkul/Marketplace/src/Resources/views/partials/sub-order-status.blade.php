<span class="row" style="gap: 4px; display: inline-flex">
    <x-marketplace::pill :tone="$subOrder->status->tone()">@lang('marketplace::app.sub-order-statuses.'.$subOrder->status->value)</x-marketplace::pill>

    @if ($subOrder->is_late && $subOrder->status->isInFulfilment())
        <x-marketplace::pill tone="solid-orange" class="strong">@lang('marketplace::app.orders.late')</x-marketplace::pill>
    @endif

    @if ($subOrder->hasOpenCancelRequest())
        <x-marketplace::pill tone="red">@lang('marketplace::app.orders.cancel-requested')</x-marketplace::pill>
    @endif

    @if ($subOrder->complaints()->whereIn('status', ['raised', 'disputed'])->exists())
        <x-marketplace::pill tone="orange">@lang('marketplace::app.complaints.issue-open')</x-marketplace::pill>
    @endif

    @if ($subOrder->refund_status === 'due')
        <x-marketplace::pill tone="orange">@lang('marketplace::app.orders.refund-due')</x-marketplace::pill>
    @endif
</span>
