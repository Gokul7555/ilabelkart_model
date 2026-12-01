<section class="card">
    <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.history')</h3></div>

    <div class="card-body timeline">
        @foreach ([
            'created_at' => 'placed',
            'accepted_at' => 'accepted',
            'production_started_at' => 'in-production',
            'dispatched_at' => 'dispatched',
            'delivered_at' => 'delivered',
            'rejected_at' => 'rejected',
            'cancelled_at' => 'cancelled',
        ] as $column => $key)
            @if ($subOrder->{$column})
                <div class="tl-item done">
                    <span class="tl-dot"></span>

                    <div class="small bold">@lang('marketplace::app.orders.timeline.'.$key)</div>

                    <div class="xs muted">
                        {{ $subOrder->{$column}->toDayDateTimeString() }}

                        @if ($key === 'rejected')
                            · @lang('marketplace::app.rejection-reasons.'.$subOrder->rejection_reason){{ $subOrder->rejection_note ? ': '.$subOrder->rejection_note : '' }}
                        @elseif ($key === 'cancelled')
                            · @lang('marketplace::app.orders.by-'.$subOrder->cancelled_by)
                        @elseif ($key === 'dispatched')
                            · {{ $subOrder->courier }} <span class="mono">{{ $subOrder->awb_number }}</span> · @lang('marketplace::app.orders.packages-count', ['count' => $subOrder->packages])
                        @endif
                    </div>
                </div>
            @endif
        @endforeach

        @if ($subOrder->status->value === 'awaiting')
            <div class="tl-item current"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.orders.accept-by', ['time' => $subOrder->accept_by->diffForHumans()])</div></div>
        @elseif ($subOrder->status->isInFulfilment())
            <div class="tl-item current"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.orders.promised-by', ['date' => $subOrder->promised_by->toFormattedDateString()])</div></div>
        @endif
    </div>
</section>
