<section class="card">
    <div class="card-head"><h3>@lang('marketplace::app.orders.items')</h3></div>

    <table class="tbl">
        <thead>
            <tr>
                <th>@lang('marketplace::app.vendor.catalog.product')</th>
                <th class="num">@lang('marketplace::app.orders.qty')</th>
                <th class="num">@lang('marketplace::app.orders.price')</th>
                <th class="num">@lang('marketplace::app.orders.total')</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($subOrder->items as $item)
                <tr>
                    <td>
                        <div class="t-name">{{ $item->name }}</div>

                        <div class="t-sub mono">{{ $item->sku }}</div>
                    </td>
                    <td class="num">{{ number_format($item->qty) }}</td>
                    <td class="num">{{ core()->formatBasePrice($item->base_price) }}</td>
                    <td class="num">{{ core()->formatBasePrice($item->base_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <dl class="kv card-body" style="border-top: 1px solid var(--border); grid-template-columns: 1fr auto">
        <dt>@lang('marketplace::app.orders.subtotal')</dt>
        <dd class="mono right">{{ core()->formatBasePrice($subOrder->base_sub_total) }}</dd>

        @if ((float) $subOrder->base_discount_amount)
            <dt>@lang('marketplace::app.orders.discount')</dt>
            <dd class="mono right">− {{ core()->formatBasePrice($subOrder->base_discount_amount) }}</dd>
        @endif

        <dt>@lang('marketplace::app.orders.tax')</dt>
        <dd class="mono right">{{ core()->formatBasePrice($subOrder->base_tax_amount) }}</dd>

        <dt>@lang('marketplace::app.orders.shipping')</dt>
        <dd class="mono right">{{ core()->formatBasePrice($subOrder->base_shipping_amount) }}</dd>

        <dt class="bold" style="color: var(--heading)">@lang('marketplace::app.orders.total')</dt>
        <dd class="mono right bold" style="color: var(--heading)">{{ core()->formatBasePrice($subOrder->base_grand_total) }}</dd>
    </dl>
</section>

<section class="card">
    <div class="card-head"><h3>@lang('marketplace::app.orders.ship-to')</h3></div>

    @php($address = $subOrder->order->shipping_address ?? $subOrder->order->billing_address)

    <div class="card-body small" style="line-height: 1.7">
        @if ($address)
            <div class="bold">{{ trim($address->first_name.' '.$address->last_name) }} {{ $address->company_name ? '· '.$address->company_name : '' }}</div>
            <div>{{ str_replace(PHP_EOL, ', ', $address->address) }}</div>
            <div>{{ $address->city }}, {{ $address->state }} {{ $address->postcode }}</div>
            <div class="muted">{{ $address->phone }} · {{ $subOrder->customer_email }}</div>
            @if ($address->vat_id)
                <div class="mono xs">GSTIN {{ $address->vat_id }}</div>
            @endif
        @else
            <span class="muted">—</span>
        @endif
    </div>
</section>
