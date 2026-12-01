<section class="card">
    <div class="card-head">
        <h3>@lang('marketplace::app.complaints.buyer-says')</h3>

        <span class="sub">@lang('marketplace::app.complaints.raised-on', ['date' => $complaint->created_at->toDayDateTimeString()])</span>
    </div>

    <dl class="kv card-body">
        <dt>@lang('marketplace::app.complaints.sub-order')</dt>
        <dd class="mono">{{ $complaint->subOrder->increment_id }} · @lang('marketplace::app.orders.items-count', ['count' => number_format($complaint->subOrder->items->sum('qty'))]) · {{ core()->formatBasePrice($complaint->subOrder->base_grand_total) }}</dd>

        <dt>@lang('marketplace::app.complaints.reason')</dt>
        <dd>@lang('marketplace::app.complaints.reasons.'.$complaint->reason)</dd>

        <dt>@lang('marketplace::app.complaints.affected')</dt>
        <dd class="mono">{{ number_format($complaint->affected_qty) }} pcs</dd>

        <dt>@lang('marketplace::app.complaints.wants')</dt>
        <dd>@lang('marketplace::app.complaints.resolutions.'.$complaint->requested_resolution)</dd>

        <dt>@lang('marketplace::app.complaints.description')</dt>
        <dd style="white-space: pre-line">{{ $complaint->description }}</dd>
    </dl>

    @if ($complaint->photos)
        <div class="card-body photo-grid" style="border-top: 1px solid var(--border)">
            @foreach ($complaint->photos as $index => $path)
                <a href="{{ route($photoRoute, [$complaint->id, $index]) }}" target="_blank" rel="noopener" class="photo-tile">
                    <img src="{{ route($photoRoute, [$complaint->id, $index]) }}" alt="{{ trans('marketplace::app.complaints.photo', ['number' => $index + 1]) }}">
                </a>
            @endforeach
        </div>
    @endif
</section>

@if ($complaint->vendor_response)
    <section class="card card-pad stack-12">
        <div class="caps muted">@lang('marketplace::app.complaints.vendor-response-'.$complaint->vendor_response, ['date' => $complaint->vendor_responded_at->toDayDateTimeString()])</div>

        <div>{{ $complaint->vendor_note ?: '—' }}</div>
    </section>
@endif

@if ($complaint->escalated_by === 'system')
    <div class="banner warning">
        <x-marketplace::icon name="clock" class="b-icon" />

        <div>@lang('marketplace::app.complaints.auto-escalated')</div>
    </div>
@endif

@if (! $complaint->status->isOpen())
    <section class="card card-pad stack-12">
        <div class="row-between">
            <div class="bold">@lang('marketplace::app.complaints.outcome')</div>

            @include('marketplace::partials.complaint-status')
        </div>

        <div class="small">
            @lang('marketplace::app.complaints.resolved-by', ['by' => trans('marketplace::app.orders.by-'.$complaint->resolved_by), 'date' => $complaint->resolved_at?->toDayDateTimeString()])

            @if ($complaint->resolution === 'refund')
                · @lang('marketplace::app.complaints.refund-of', ['amount' => core()->formatBasePrice($complaint->refund_amount)])
            @endif
        </div>

        @if ($complaint->admin_note)
            <div class="small"><b>@lang('marketplace::app.complaints.team-note')</b> {{ $complaint->admin_note }}</div>
        @endif

        @if ($complaint->reprint_dispatched_at)
            <div class="small">@lang('marketplace::app.complaints.reprint-sent', ['courier' => $complaint->reprint_courier, 'awb' => $complaint->reprint_awb, 'date' => $complaint->reprint_dispatched_at->toFormattedDateString()])</div>
        @endif
    </section>
@endif
