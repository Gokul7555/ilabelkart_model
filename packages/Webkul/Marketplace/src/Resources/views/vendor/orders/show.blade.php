@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', $subOrder->increment_id)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.orders.index') }}">@lang('marketplace::app.orders.title')</a>
        /
        <span aria-current="page">{{ $subOrder->increment_id }}</span>
    </nav>

    <x-marketplace::page-header icon="orders" :title="trans('marketplace::app.orders.sub-order-number', ['number' => $subOrder->increment_id])" :subtitle="$subOrder->customer_name">
        <x-slot:actions>
            @include('marketplace::partials.sub-order-status', ['subOrder' => $subOrder])
        </x-slot>
    </x-marketplace::page-header>

    @if ($subOrder->hasOpenCancelRequest())
        <div class="banner warning" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div><b>@lang('marketplace::app.orders.cancel-request-title')</b> {{ $subOrder->cancel_request_reason }}</div>

            <div class="b-actions">
                <form method="POST" action="{{ route('vendor.orders.cancellation.approve', $subOrder->id) }}" data-confirm="{{ trans('marketplace::app.orders.approve-cancel-confirm') }}">
                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">@lang('marketplace::app.orders.approve-cancel')</button>
                </form>

                <form method="POST" action="{{ route('vendor.orders.cancellation.decline', $subOrder->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-secondary btn-sm">@lang('marketplace::app.orders.decline-cancel')</button>
                </form>
            </div>
        </div>
    @endif

    @if ($subOrder->isOverdue())
        <div class="banner danger" style="margin-bottom: 16px">
            <x-marketplace::icon name="truck" class="b-icon" />

            <div>@lang('marketplace::app.orders.late-hint', ['date' => $subOrder->promised_by->toFormattedDateString()])</div>
        </div>
    @endif

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.sub-order-summary')
        </div>

        <div class="stack-16">
            @if ($subOrder->status->value === 'awaiting')
                <section class="card">
                    <div class="card-head">
                        <h3>@lang('marketplace::app.orders.respond')</h3>

                        <span class="sub">@lang('marketplace::app.orders.accept-by', ['time' => $subOrder->accept_by->diffForHumans()])</span>
                    </div>

                    <div class="card-body stack-16">
                        <form method="POST" action="{{ route('vendor.orders.accept', $subOrder->id) }}">
                            @csrf

                            <button type="submit" class="btn btn-success btn-block btn-lg">
                                <x-marketplace::icon name="check" :size="16" /> @lang('marketplace::app.orders.accept')
                            </button>

                            <p class="xs muted" style="margin-top: 6px">@lang('marketplace::app.orders.accept-hint')</p>
                        </form>

                        <details class="reveal" @if ($errors->hasAny(['reason', 'note'])) open @endif>
                            <summary class="btn btn-outline-danger btn-block">@lang('marketplace::app.orders.reject')</summary>

                            <form method="POST" action="{{ route('vendor.orders.reject', $subOrder->id) }}" class="stack-12">
                                @csrf

                                <x-marketplace::field name="reason" :label="trans('marketplace::app.orders.reject-reason')">
                                    <select id="reason" name="reason" class="select" required>
                                        @foreach (config('marketplace.orders.rejection_reasons') as $reason)
                                            <option value="{{ $reason }}">@lang('marketplace::app.rejection-reasons.'.$reason)</option>
                                        @endforeach
                                    </select>
                                </x-marketplace::field>

                                <x-marketplace::field name="note" :label="trans('marketplace::app.orders.reject-note')">
                                    <textarea id="note" name="note" class="textarea" rows="3">{{ old('note') }}</textarea>
                                </x-marketplace::field>

                                <button type="submit" class="btn btn-danger btn-block">@lang('marketplace::app.orders.confirm-reject')</button>
                            </form>
                        </details>
                    </div>
                </section>
            @endif

            @if ($subOrder->status->isInFulfilment())
                <section class="card">
                    <div class="card-head">
                        <h3>@lang('marketplace::app.orders.dispatch-now')</h3>

                        <span class="sub">@lang('marketplace::app.orders.promised-by', ['date' => $subOrder->promised_by->toFormattedDateString()])</span>
                    </div>

                    <div class="card-body stack-16">
                        @if ($subOrder->status->value === 'accepted')
                            <form method="POST" action="{{ route('vendor.orders.production', $subOrder->id) }}">
                                @csrf

                                <button type="submit" class="btn btn-secondary btn-block">@lang('marketplace::app.orders.start-production')</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('vendor.orders.dispatch', $subOrder->id) }}" enctype="multipart/form-data" class="stack-12" novalidate>
                            @csrf

                            <x-marketplace::field name="courier" :label="trans('marketplace::app.orders.courier')">
                                <input id="courier" name="courier" class="input" list="couriers" value="{{ old('courier') }}" required>

                                <datalist id="couriers">
                                    @foreach (config('marketplace.orders.couriers') as $courier)
                                        <option value="{{ $courier }}">
                                    @endforeach
                                </datalist>
                            </x-marketplace::field>

                            <x-marketplace::field name="awb_number" :label="trans('marketplace::app.orders.awb')">
                                <input id="awb_number" name="awb_number" class="input mono" value="{{ old('awb_number') }}" required>
                            </x-marketplace::field>

                            <div class="form-grid">
                                <x-marketplace::field name="packages" :label="trans('marketplace::app.orders.packages')">
                                    <input id="packages" name="packages" type="number" min="1" class="input mono" value="{{ old('packages', 1) }}" required>
                                </x-marketplace::field>

                                <x-marketplace::field name="invoice_number" :label="trans('marketplace::app.orders.invoice-number')">
                                    <input id="invoice_number" name="invoice_number" class="input mono" value="{{ old('invoice_number') }}" required>
                                </x-marketplace::field>
                            </div>

                            <x-marketplace::field name="invoice" :label="trans('marketplace::app.orders.invoice-file')">
                                <input id="invoice" type="file" name="invoice" accept=".pdf,.jpg,.jpeg,.png">
                            </x-marketplace::field>

                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                <x-marketplace::icon name="truck" :size="16" /> @lang('marketplace::app.orders.dispatch-now')
                            </button>
                        </form>
                    </div>
                </section>
            @endif

            @if ($subOrder->invoice_path)
                <a href="{{ route('vendor.orders.invoice', $subOrder->id) }}" class="btn btn-secondary btn-block">
                    <x-marketplace::icon name="download" :size="15" /> @lang('marketplace::app.orders.download-invoice')
                </a>
            @endif

            @include('marketplace::partials.sub-order-timeline')
        </div>
    </div>
@endsection
