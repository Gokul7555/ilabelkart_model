@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.rfq.vendor-title'))

@section('content')
    <x-marketplace::page-header icon="receipt" :title="trans('marketplace::app.rfq.vendor-title')" :subtitle="trans('marketplace::app.rfq.vendor-subtitle')" />

    <div class="fchips" style="margin-bottom: 14px">
        @foreach (\Webkul\Marketplace\Repositories\RfqInviteRepository::FILTERS as $key)
            <a href="{{ route('vendor.rfqs.index', ['filter' => $key]) }}" class="fchip" aria-pressed="{{ $filter === $key ? 'true' : 'false' }}">
                @lang('marketplace::app.rfq.filters.'.$key)

                <span class="n">{{ $counts[$key] }}</span>
            </a>
        @endforeach
    </div>

    <div class="card">
        @if ($invites->isEmpty())
            <div class="empty">
                <div class="e-icon"><x-marketplace::icon name="receipt" :size="22" /></div>

                <h4>@lang('marketplace::app.rfq.empty')</h4>

                <p class="small">@lang('marketplace::app.rfq.vendor-empty-hint')</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>@lang('marketplace::app.complaints.reference')</th>
                            <th>@lang('marketplace::app.rfq.spec')</th>
                            <th class="num">@lang('marketplace::app.rfq.quantity')</th>
                            <th>@lang('marketplace::app.rfq.needed-by')</th>
                            <th>@lang('marketplace::app.rfq.closes')</th>
                            <th>@lang('marketplace::app.vendor.catalog.status')</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($invites as $invite)
                            @php($rfq = $invite->rfq)

                            <tr class="clickable" onclick="location.href='{{ route('vendor.rfqs.show', $rfq->id) }}'">
                                <td><a href="{{ route('vendor.rfqs.show', $rfq->id) }}" class="t-name mono">{{ $rfq->reference }}</a></td>
                                <td class="small">
                                    @lang('marketplace::app.label-types.'.$rfq->label_type) · @lang('marketplace::app.materials.'.$rfq->material)

                                    <div class="t-sub">{{ $rfq->sizeLabel() }}</div>
                                </td>
                                <td class="num">{{ number_format($rfq->quantity) }}</td>
                                <td class="small">{{ $rfq->needed_by->toFormattedDateString() }}</td>
                                <td class="small">{{ $rfq->status->isReceiving() ? $rfq->expires_at->diffForHumans() : '—' }}</td>
                                <td><x-marketplace::pill :tone="$rfq->status->tone()">@lang('marketplace::app.rfq-statuses.'.$rfq->status->value)</x-marketplace::pill></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('marketplace::partials.pager', ['paginator' => $invites])
        @endif
    </div>
@endsection
