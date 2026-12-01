@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $subOrder->increment_id)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.orders.index') }}">@lang('marketplace::app.admin.orders.title')</a>
        /
        <span aria-current="page">{{ $subOrder->increment_id }}</span>
    </nav>

    <x-marketplace::page-header icon="orders" :title="trans('marketplace::app.orders.sub-order-number', ['number' => $subOrder->increment_id])" :subtitle="$subOrder->vendor->company_name.' → '.$subOrder->customer_name">
        <x-slot:actions>
            @include('marketplace::partials.sub-order-status', ['subOrder' => $subOrder])
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.sub-order-summary')
        </div>

        <div class="stack-16">
            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.index.vendor')</h3></div>

                <div class="card-body stack-12 small">
                    <a href="{{ route('admin.marketplace.vendors.view', $subOrder->vendor_id) }}" class="bold">{{ $subOrder->vendor->company_name }}</a>

                    <div class="row wrap">
                        <a href="mailto:{{ $subOrder->vendor->email }}" class="btn btn-secondary btn-sm"><x-marketplace::icon name="mail" :size="14" /> {{ $subOrder->vendor->email }}</a>

                        @if ($subOrder->vendor->phone)
                            <a href="tel:+91{{ $subOrder->vendor->phone }}" class="btn btn-secondary btn-sm"><x-marketplace::icon name="phone" :size="14" /> {{ $subOrder->vendor->phone }}</a>
                        @endif
                    </div>

                    <a href="{{ route('admin.sales.orders.view', $subOrder->order_id) }}">@lang('marketplace::app.admin.orders.open-order', ['number' => $subOrder->order->increment_id])</a>
                </div>
            </section>

            @if ($subOrder->refund_status === 'due')
                <div class="banner warning">
                    <x-marketplace::icon name="wallet" class="b-icon" />

                    <div>@lang('marketplace::app.admin.orders.refund-due', ['amount' => core()->formatBasePrice($subOrder->refund_amount)])</div>
                </div>

                @if (bouncer()->hasPermission('marketplace.orders.intervene'))
                    <form method="POST" action="{{ route('admin.marketplace.orders.refund', $subOrder->id) }}" data-confirm="{{ trans('marketplace::app.admin.orders.refund-confirm') }}">
                        @csrf

                        <button type="submit" class="btn btn-warning btn-block">@lang('marketplace::app.admin.orders.issue-refund')</button>
                    </form>
                @endif
            @elseif ($subOrder->refund_status === 'refunded')
                <div class="banner success">
                    <x-marketplace::icon name="check" class="b-icon" />

                    <div>@lang('marketplace::app.admin.orders.refunded', ['amount' => core()->formatBasePrice($subOrder->refund_amount), 'date' => $subOrder->refunded_at?->toFormattedDateString()])</div>
                </div>
            @endif

            @if (bouncer()->hasPermission('marketplace.orders.intervene'))
                @if ($subOrder->hasOpenCancelRequest())
                    <section class="card card-pad stack-12">
                        <div class="bold">@lang('marketplace::app.orders.cancel-request-title')</div>

                        <div class="small">{{ $subOrder->cancel_request_reason }}</div>

                        <form method="POST" action="{{ route('admin.marketplace.orders.cancellation.decline', $subOrder->id) }}">
                            @csrf

                            <button type="submit" class="btn btn-secondary btn-block">@lang('marketplace::app.orders.decline-cancel')</button>
                        </form>
                    </section>
                @endif

                @if ($subOrder->status->value === 'awaiting' || $subOrder->status->isInFulfilment())
                    <form method="POST" action="{{ route('admin.marketplace.orders.cancel', $subOrder->id) }}" data-confirm="{{ trans('marketplace::app.admin.orders.cancel-confirm') }}">
                        @csrf

                        <button type="submit" class="btn btn-outline-danger btn-block">@lang('marketplace::app.admin.orders.cancel')</button>
                    </form>
                @endif

                @if ($subOrder->status->value === 'dispatched')
                    <form method="POST" action="{{ route('admin.marketplace.orders.delivered', $subOrder->id) }}">
                        @csrf

                        <button type="submit" class="btn btn-success btn-block">@lang('marketplace::app.admin.orders.mark-delivered')</button>
                    </form>
                @endif
            @endif

            @if ($subOrder->invoice_path)
                <a href="{{ route('admin.marketplace.orders.invoice', $subOrder->id) }}" class="btn btn-secondary btn-block">
                    <x-marketplace::icon name="download" :size="15" /> @lang('marketplace::app.orders.download-invoice')
                </a>
            @endif

            @include('marketplace::partials.sub-order-timeline')
        </div>
    </div>
@endsection
