@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $rfq->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.rfqs.index') }}">@lang('marketplace::app.admin.rfqs.title')</a>
        /
        <span aria-current="page">{{ $rfq->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="receipt" :title="$rfq->reference" :subtitle="$rfq->customer?->email">
        <x-slot:actions>
            <x-marketplace::pill :tone="$rfq->status->tone()" class="strong">@lang('marketplace::app.rfq-statuses.'.$rfq->status->value)</x-marketplace::pill>

            @if ($rfq->order_id)
                <a href="{{ route('admin.sales.orders.view', $rfq->order_id) }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.admin.orders.open-order', ['number' => $rfq->order->increment_id])</a>
            @endif
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <section class="card">
            <div class="card-head"><h3>@lang('marketplace::app.admin.rfqs.invited')</h3></div>

            <table class="tbl">
                <thead>
                    <tr>
                        <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                        <th class="num">@lang('marketplace::app.rfq.unit-price')</th>
                        <th class="num">@lang('marketplace::app.orders.total')</th>
                        <th class="num">@lang('marketplace::app.vendor.capabilities.lead-time')</th>
                        <th>@lang('marketplace::app.vendor.catalog.status')</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($rfq->invites as $invite)
                        @php($quote = $rfq->quotes->firstWhere('vendor_id', $invite->vendor_id))

                        <tr>
                            <td><a href="{{ route('admin.marketplace.vendors.view', $invite->vendor_id) }}">{{ $invite->vendor->company_name }}</a></td>
                            <td class="num">{{ $quote ? core()->formatBasePrice($quote->unit_price) : '—' }}</td>
                            <td class="num">{{ $quote ? core()->formatBasePrice($quote->total()) : '—' }}</td>
                            <td class="num">{{ $quote ? $quote->lead_time_days.' d' : '—' }}</td>
                            <td>
                                @if ($quote)
                                    <x-marketplace::pill :tone="$quote->status->tone()">@lang('marketplace::app.quote-statuses.'.$quote->status->value)</x-marketplace::pill>
                                @elseif ($invite->passed_at)
                                    <x-marketplace::pill tone="grey" :title="$invite->pass_reason">@lang('marketplace::app.admin.rfqs.passed')</x-marketplace::pill>
                                @else
                                    <span class="small muted">@lang('marketplace::app.admin.rfqs.no-reply')</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <div class="stack-16">
            @include('marketplace::partials.rfq-spec', ['artworkRoute' => 'admin.marketplace.rfqs.artwork'])
        </div>
    </div>
@endsection
