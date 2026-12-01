<span class="row" style="gap: 4px; display: inline-flex">
    <x-marketplace::pill :tone="$complaint->status->tone()">@lang('marketplace::app.complaint-statuses.'.$complaint->status->value)</x-marketplace::pill>

    @if ($complaint->resolution && $complaint->resolution !== 'rejected')
        <x-marketplace::pill tone="grey">@lang('marketplace::app.complaints.resolutions.'.$complaint->resolution)</x-marketplace::pill>
    @endif

    @if ($complaint->refund_status === 'due')
        <x-marketplace::pill tone="orange">@lang('marketplace::app.orders.refund-due')</x-marketplace::pill>
    @endif
</span>
