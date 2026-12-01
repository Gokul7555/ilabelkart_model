<div class="table-wrap">
    <table class="tbl">
        <thead>
            <tr>
                <th>@lang('marketplace::app.settlements.line')</th>
                <th>@lang('marketplace::app.settlements.eligible-on')</th>
                <th class="num">@lang('marketplace::app.settlements.gross')</th>
                <th class="num">@lang('marketplace::app.settlements.commission')</th>
                <th class="num">@lang('marketplace::app.settlements.tds')</th>
                <th class="num">@lang('marketplace::app.settlements.net')</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($lines as $line)
                <tr>
                    <td>
                        <div class="t-name">{{ $line->description }}</div>

                        @if ($line->type === 'adjustment')
                            <div class="t-sub">@lang('marketplace::app.settlements.adjustment')</div>
                        @endif
                    </td>
                    <td class="small">{{ $line->eligible_at->toFormattedDateString() }}</td>
                    <td class="num">{{ core()->formatBasePrice($line->gross_amount) }}</td>
                    <td class="num">
                        − {{ core()->formatBasePrice($line->commission_amount) }}

                        @if ((float) $line->commission_rate)
                            <div class="t-sub">{{ rtrim(rtrim(number_format($line->commission_rate, 2), '0'), '.') }}%</div>
                        @endif
                    </td>
                    <td class="num">
                        − {{ core()->formatBasePrice($line->tds_amount) }}

                        @if ((float) $line->tds_rate)
                            <div class="t-sub">{{ rtrim(rtrim(number_format($line->tds_rate, 2), '0'), '.') }}%</div>
                        @endif
                    </td>
                    <td class="num bold">{{ core()->formatBasePrice($line->net_amount) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
