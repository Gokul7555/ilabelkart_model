<div class="card">
    @if ($subOrders->isEmpty())
        <div class="empty">
            <div class="e-icon"><x-marketplace::icon name="orders" :size="22" /></div>

            <h4>@lang('marketplace::app.orders.empty')</h4>
        </div>
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>@lang('marketplace::app.orders.sub-order')</th>
                        @if ($showVendor)
                            <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                        @endif
                        <th>@lang('marketplace::app.orders.buyer')</th>
                        <th class="num">@lang('marketplace::app.orders.qty')</th>
                        <th class="num">@lang('marketplace::app.orders.total')</th>
                        <th>@lang('marketplace::app.orders.deadline')</th>
                        <th>@lang('marketplace::app.vendor.catalog.status')</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($subOrders as $subOrder)
                        <tr class="clickable" onclick="location.href='{{ route($viewRoute, $subOrder->id) }}'">
                            <td>
                                <a href="{{ route($viewRoute, $subOrder->id) }}" class="t-name mono">{{ $subOrder->increment_id }}</a>

                                <div class="t-sub">{{ $subOrder->created_at->toDayDateTimeString() }}</div>
                            </td>

                            @if ($showVendor)
                                <td class="small">{{ $subOrder->vendor->company_name }}</td>
                            @endif

                            <td class="small">
                                {{ $subOrder->customer_name }}

                                <div class="t-sub">{{ $subOrder->customer_email }}</div>
                            </td>

                            <td class="num">{{ number_format($subOrder->items->sum('qty')) }}</td>

                            <td class="num">{{ core()->formatBasePrice($subOrder->base_grand_total) }}</td>

                            <td class="small">@include('marketplace::partials.sub-order-deadline', ['subOrder' => $subOrder])</td>

                            <td>@include('marketplace::partials.sub-order-status', ['subOrder' => $subOrder])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('marketplace::partials.pager', ['paginator' => $subOrders])
    @endif
</div>
