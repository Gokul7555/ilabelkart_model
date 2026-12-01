<dl class="kv card-body" style="grid-template-columns: 1fr auto">
    <dt>@lang('marketplace::app.settlements.order-amount')</dt>
    <dd class="mono right">{{ core()->formatBasePrice($payout->gross_amount) }}</dd>

    <dt>@lang('marketplace::app.settlements.commission')</dt>
    <dd class="mono right">− {{ core()->formatBasePrice($payout->commission_amount) }}</dd>

    <dt>@lang('marketplace::app.settlements.tds')</dt>
    <dd class="mono right">− {{ core()->formatBasePrice($payout->tds_amount) }}</dd>

    @if ((float) $payout->adjustment_amount)
        <dt>@lang('marketplace::app.settlements.adjustments')</dt>
        <dd class="mono right">{{ core()->formatBasePrice($payout->adjustment_amount) }}</dd>
    @endif

    <dt class="bold" style="color: var(--heading)">@lang('marketplace::app.settlements.net-payout')</dt>
    <dd class="mono right bold" style="color: var(--heading); font-size: 18px">{{ core()->formatBasePrice($payout->net_amount) }}</dd>
</dl>
