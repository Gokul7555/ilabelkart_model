<div class="table-wrap">
    <table class="tbl">
        <thead>
            <tr>
                <th>@lang('marketplace::app.settlements.reference')</th>
                @if ($showVendor)
                    <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                @endif
                <th>@lang('marketplace::app.settlements.cycle-date')</th>
                <th class="num">@lang('marketplace::app.settlements.orders')</th>
                <th class="num">@lang('marketplace::app.settlements.gross')</th>
                <th class="num">@lang('marketplace::app.settlements.net')</th>
                <th>@lang('marketplace::app.settlements.utr')</th>
                <th>@lang('marketplace::app.vendor.catalog.status')</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($payouts as $payout)
                <tr class="clickable" onclick="location.href='{{ route($viewRoute, $payout->id) }}'">
                    <td><a href="{{ route($viewRoute, $payout->id) }}" class="t-name mono">{{ $payout->reference }}</a></td>
                    @if ($showVendor)
                        <td class="small">{{ $payout->vendor->company_name }}</td>
                    @endif
                    <td class="small">{{ $payout->period_end->toFormattedDateString() }}</td>
                    <td class="num">{{ $payout->line_count }}</td>
                    <td class="num">{{ core()->formatBasePrice($payout->gross_amount) }}</td>
                    <td class="num bold">{{ core()->formatBasePrice($payout->net_amount) }}</td>
                    <td class="mono xs">{{ $payout->utr_number ?? '—' }}</td>
                    <td>@include('marketplace::partials.payout-status', ['payout' => $payout])</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@include('marketplace::partials.pager', ['paginator' => $payouts])
