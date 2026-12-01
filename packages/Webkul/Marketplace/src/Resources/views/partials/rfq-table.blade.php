<div class="card">
    @if ($rfqs->isEmpty())
        <div class="empty">
            <div class="e-icon"><x-marketplace::icon name="receipt" :size="22" /></div>

            <h4>@lang('marketplace::app.rfq.empty')</h4>
        </div>
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>@lang('marketplace::app.complaints.reference')</th>
                        @if ($showBuyer)
                            <th>@lang('marketplace::app.orders.buyer')</th>
                        @endif
                        <th>@lang('marketplace::app.rfq.spec')</th>
                        <th class="num">@lang('marketplace::app.rfq.quantity')</th>
                        <th class="num">@lang('marketplace::app.rfq.vendors')</th>
                        <th class="num">@lang('marketplace::app.rfq.quotes')</th>
                        <th>@lang('marketplace::app.rfq.closes')</th>
                        <th>@lang('marketplace::app.vendor.catalog.status')</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($rfqs as $rfq)
                        <tr class="clickable" onclick="location.href='{{ route($viewRoute, $rfq->id) }}'">
                            <td><a href="{{ route($viewRoute, $rfq->id) }}" class="t-name mono">{{ $rfq->reference }}</a></td>
                            @if ($showBuyer)
                                <td class="small">{{ $rfq->customer?->email }}</td>
                            @endif
                            <td class="small">
                                @lang('marketplace::app.label-types.'.$rfq->label_type) · @lang('marketplace::app.materials.'.$rfq->material)

                                <div class="t-sub">{{ $rfq->sizeLabel() }}</div>
                            </td>
                            <td class="num">{{ number_format($rfq->quantity) }}</td>
                            <td class="num">{{ $rfq->invites_count }}</td>
                            <td class="num">{{ $rfq->quotes->where('status', \Webkul\Marketplace\Enums\QuoteStatus::SUBMITTED)->count() + $rfq->quotes->where('status', \Webkul\Marketplace\Enums\QuoteStatus::ACCEPTED)->count() }}</td>
                            <td class="small">{{ $rfq->status->isReceiving() ? $rfq->expires_at->diffForHumans() : '—' }}</td>
                            <td><x-marketplace::pill :tone="$rfq->status->tone()">@lang('marketplace::app.rfq-statuses.'.$rfq->status->value)</x-marketplace::pill></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('marketplace::partials.pager', ['paginator' => $rfqs])
    @endif
</div>
