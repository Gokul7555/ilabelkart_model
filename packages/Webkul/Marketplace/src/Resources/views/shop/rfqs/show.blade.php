@extends('marketplace::layouts.panel', ['panel' => 'buyer'])

@section('title', $rfq->reference)

@php
    $quotes = $rfq->quotes->whereIn('status', [\Webkul\Marketplace\Enums\QuoteStatus::SUBMITTED, \Webkul\Marketplace\Enums\QuoteStatus::ACCEPTED])->sortBy('unit_price');
    $best = $quotes->first();
@endphp

@section('content')
    <nav class="crumbs">
        <a href="{{ route('marketplace.rfqs.index') }}">@lang('marketplace::app.rfq.title')</a>
        /
        <span aria-current="page">{{ $rfq->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="receipt" :title="$rfq->reference" :subtitle="trans('marketplace::app.label-types.'.$rfq->label_type).' · '.$rfq->sizeLabel().' · '.number_format($rfq->quantity).' pcs'">
        <x-slot:actions>
            <x-marketplace::pill :tone="$rfq->status->tone()" class="strong">@lang('marketplace::app.rfq-statuses.'.$rfq->status->value)</x-marketplace::pill>

            @if ($rfq->status->isReceiving())
                <form method="POST" action="{{ route('marketplace.rfqs.close', $rfq->id) }}" data-confirm="{{ trans('marketplace::app.rfq.close-confirm') }}">
                    @csrf

                    <button type="submit" class="btn btn-ghost btn-sm">@lang('marketplace::app.rfq.close')</button>
                </form>
            @endif
        </x-slot>
    </x-marketplace::page-header>

    @if ($rfq->status->value === 'accepted')
        <div class="banner success" style="margin-bottom: 16px">
            <x-marketplace::icon name="check" class="b-icon" />

            <div>@lang('marketplace::app.rfq.accepted-hint')</div>

            <div class="b-actions">
                <form method="POST" action="{{ route('marketplace.rfqs.checkout', $rfq->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-primary btn-sm">@lang('marketplace::app.rfq.go-checkout')</button>
                </form>
            </div>
        </div>
    @elseif ($rfq->status->value === 'ordered')
        <div class="banner success" style="margin-bottom: 16px">
            <x-marketplace::icon name="check" class="b-icon" />

            <div>@lang('marketplace::app.rfq.ordered-hint')</div>

            <div class="b-actions"><a href="{{ route('shop.customers.account.orders.view', $rfq->order_id) }}" class="btn btn-primary btn-sm">@lang('marketplace::app.rfq.view-order')</a></div>
        </div>
    @elseif ($rfq->status->isReceiving())
        <div class="banner info" style="margin-bottom: 16px">
            <x-marketplace::icon name="clock" class="b-icon" />

            <div>@lang('marketplace::app.rfq.receiving-hint', ['count' => $rfq->invites()->count(), 'time' => $rfq->expires_at->diffForHumans()])</div>
        </div>
    @endif

    <div class="split wide-left">
        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.rfq.compare')</h3>

                <span class="count-pill">{{ $quotes->count() }}</span>
            </div>

            @if ($quotes->isEmpty())
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="clock" :size="22" /></div>

                    <h4>@lang('marketplace::app.rfq.no-quotes')</h4>
                </div>
            @else
                <div class="table-wrap">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                                <th class="num">@lang('marketplace::app.rfq.unit-price')</th>
                                <th class="num">@lang('marketplace::app.orders.total')</th>
                                <th class="num">@lang('marketplace::app.vendor.capabilities.lead-time')</th>
                                <th>@lang('marketplace::app.rfq.valid-until')</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($quotes as $quote)
                                <tr>
                                    <td>
                                        <div class="t-name">{{ $quote->vendor->company_name }} @if ($quote->is($best) && $quotes->count() > 1)<x-marketplace::pill tone="green">@lang('marketplace::app.rfq.lowest')</x-marketplace::pill>@endif</div>

                                        <div class="t-sub">{{ $quote->vendor->city }}{{ $quote->note ? ' · '.$quote->note : '' }}</div>
                                    </td>
                                    <td class="num">{{ core()->formatBasePrice($quote->unit_price) }}</td>
                                    <td class="num bold">{{ core()->formatBasePrice($quote->total()) }}</td>
                                    <td class="num">{{ $quote->lead_time_days }} d</td>
                                    <td class="small">{{ $quote->valid_until->toFormattedDateString() }}</td>
                                    <td class="right">
                                        @if ($quote->status->value === 'accepted')
                                            <x-marketplace::pill tone="green">@lang('marketplace::app.quote-statuses.accepted')</x-marketplace::pill>
                                        @elseif ($rfq->status->isReceiving() && $quote->isValid())
                                            <form method="POST" action="{{ route('marketplace.rfqs.accept', [$rfq->id, $quote->id]) }}" data-confirm="{{ trans('marketplace::app.rfq.accept-confirm', ['vendor' => $quote->vendor->company_name, 'total' => core()->formatBasePrice($quote->total())]) }}">
                                                @csrf

                                                <button type="submit" class="btn btn-primary btn-xs">@lang('marketplace::app.rfq.accept')</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="xs muted card-body">@lang('marketplace::app.rfq.gst-note')</p>
            @endif
        </section>

        <div class="stack-16">
            @include('marketplace::partials.rfq-spec', ['artworkRoute' => 'marketplace.rfqs.artwork'])
        </div>
    </div>
@endsection
