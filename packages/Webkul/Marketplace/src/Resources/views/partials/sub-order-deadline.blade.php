@if ($subOrder->status->value === 'awaiting')
    <span @class(['bold' => $subOrder->accept_by->lt(now()->addHours(12))]) style="{{ $subOrder->accept_by->lt(now()->addHours(12)) ? 'color: var(--danger)' : '' }}">
        @lang('marketplace::app.orders.accept-by', ['time' => $subOrder->accept_by->diffForHumans()])
    </span>
@elseif ($subOrder->status->isInFulfilment())
    <span style="{{ $subOrder->isOverdue() ? 'color: var(--danger); font-weight: 600' : '' }}">
        @lang('marketplace::app.orders.promised-by', ['date' => $subOrder->promised_by->toFormattedDateString()])
    </span>
@elseif ($subOrder->status->value === 'dispatched')
    <span class="mono xs">{{ $subOrder->courier }} · {{ $subOrder->awb_number }}</span>
@else
    —
@endif
