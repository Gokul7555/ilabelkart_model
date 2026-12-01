@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $complaint->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.complaints.index') }}">@lang('marketplace::app.admin.complaints.title')</a>
        /
        <span aria-current="page">{{ $complaint->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="alert" :title="$complaint->reference" :subtitle="$complaint->vendor->company_name.' ← '.$complaint->subOrder->customer_name">
        <x-slot:actions>
            @include('marketplace::partials.complaint-status')

            <a href="{{ route('admin.marketplace.orders.view', $complaint->sub_order_id) }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.complaints.open-order')</a>
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.complaint-details', ['photoRoute' => 'admin.marketplace.complaints.photo'])
        </div>

        <div class="stack-16">
            @if ($complaint->status->isOpen() && bouncer()->hasPermission('marketplace.complaints.decide'))
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.decision')</h3></div>

                    <form method="POST" action="{{ route('admin.marketplace.complaints.decide', $complaint->id) }}" class="card-body stack-12" novalidate>
                        @csrf

                        @if ($complaint->awaitsVendor())
                            <div class="banner info">
                                <x-marketplace::icon name="info" class="b-icon" />

                                <div>@lang('marketplace::app.admin.complaints.vendor-has-time', ['time' => $complaint->respond_by->diffForHumans()])</div>
                            </div>
                        @endif

                        <x-marketplace::field name="amount" :label="trans('marketplace::app.complaints.refund-amount')" :hint="trans('marketplace::app.complaints.refund-hint', ['max' => core()->formatBasePrice($maxRefund)])">
                            <input id="amount" name="amount" type="number" step="0.01" min="0.01" max="{{ $maxRefund }}" class="input mono" value="{{ old('amount', $suggestedRefund) }}">
                        </x-marketplace::field>

                        <x-marketplace::field name="note" :label="trans('marketplace::app.admin.complaints.note')" :hint="trans('marketplace::app.admin.complaints.note-hint')">
                            <textarea id="note" name="note" class="textarea" rows="3" required>{{ old('note') }}</textarea>
                        </x-marketplace::field>

                        <div class="col">
                            <button type="submit" name="decision" value="refund" class="btn btn-success">@lang('marketplace::app.admin.complaints.refund')</button>

                            <button type="submit" name="decision" value="reprint" class="btn btn-primary">@lang('marketplace::app.admin.complaints.reprint')</button>

                            <button type="submit" name="decision" value="reject" class="btn btn-outline-danger">@lang('marketplace::app.admin.complaints.reject')</button>
                        </div>

                        <p class="xs muted">@lang('marketplace::app.complaints.accept-hint')</p>
                    </form>
                </section>
            @endif

            @if ($complaint->refund_status === 'due')
                <div class="banner warning">
                    <x-marketplace::icon name="wallet" class="b-icon" />

                    <div>@lang('marketplace::app.admin.complaints.refund-manual', ['amount' => core()->formatBasePrice($complaint->refund_amount)])</div>
                </div>

                @if (bouncer()->hasPermission('marketplace.complaints.decide'))
                    <form method="POST" action="{{ route('admin.marketplace.complaints.refunded', $complaint->id) }}">
                        @csrf

                        <button type="submit" class="btn btn-secondary btn-block">@lang('marketplace::app.admin.complaints.mark-refunded')</button>
                    </form>
                @endif
            @endif
        </div>
    </div>
@endsection
