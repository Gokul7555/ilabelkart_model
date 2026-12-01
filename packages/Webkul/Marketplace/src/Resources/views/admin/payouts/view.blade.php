@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $payout->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.payouts.index') }}">@lang('marketplace::app.admin.payouts.title')</a>
        /
        <span aria-current="page">{{ $payout->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="wallet" :title="$payout->reference" :subtitle="$payout->vendor->company_name">
        <x-slot:actions>
            @include('marketplace::partials.payout-status')
        </x-slot>
    </x-marketplace::page-header>

    @if ($payout->status->value === 'on_hold')
        <div class="banner danger" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div><b>@lang('marketplace::app.settlements.held')</b> {{ $payout->hold_reason }}</div>
        </div>
    @endif

    <div class="split wide-left">
        <section class="card">
            <div class="card-head"><h3>@lang('marketplace::app.settlements.lines')</h3></div>

            @include('marketplace::partials.payout-lines', ['lines' => $payout->lines])
        </section>

        <div class="stack-16">
            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.settlements.summary')</h3></div>

                @include('marketplace::partials.payout-breakdown')
            </section>

            @if (bouncer()->hasPermission('marketplace.payouts.manage'))
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.decision')</h3></div>

                    <div class="card-body stack-12">
                        @if ($payout->status->value === 'in_cycle')
                            @if ($payout->vendor->bankAccount?->status?->value !== 'verified')
                                <div class="banner warning">
                                    <x-marketplace::icon name="bank" class="b-icon" />

                                    <div>@lang('marketplace::app.settlements.errors.bank-unverified')</div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.marketplace.payouts.release', $payout->id) }}">
                                @csrf

                                <button type="submit" class="btn btn-primary btn-block" @disabled($payout->vendor->bankAccount?->status?->value !== 'verified')>
                                    @lang('marketplace::app.admin.payouts.release')
                                </button>
                            </form>
                        @elseif ($payout->status->value === 'processing')
                            <form method="POST" action="{{ route('admin.marketplace.payouts.paid', $payout->id) }}" class="stack-12" novalidate>
                                @csrf

                                <x-marketplace::field name="utr_number" :label="trans('marketplace::app.settlements.utr')" :hint="trans('marketplace::app.admin.payouts.utr-hint')">
                                    <input id="utr_number" name="utr_number" class="input mono" value="{{ old('utr_number') }}" maxlength="22" style="text-transform: uppercase" required>
                                </x-marketplace::field>

                                <button type="submit" class="btn btn-success btn-block">@lang('marketplace::app.admin.payouts.mark-paid')</button>
                            </form>
                        @elseif ($payout->status->value === 'on_hold')
                            <form method="POST" action="{{ route('admin.marketplace.payouts.resume', $payout->id) }}">
                                @csrf

                                <button type="submit" class="btn btn-primary btn-block">@lang('marketplace::app.admin.payouts.resume')</button>
                            </form>
                        @endif

                        @if (in_array($payout->status->value, ['in_cycle', 'processing']))
                            <details class="reveal" @if ($errors->has('reason')) open @endif>
                                <summary class="btn btn-outline-danger btn-block">@lang('marketplace::app.admin.payouts.hold')</summary>

                                <form method="POST" action="{{ route('admin.marketplace.payouts.hold', $payout->id) }}" class="stack-12">
                                    @csrf

                                    <x-marketplace::field name="reason" :label="trans('marketplace::app.admin.vendors.view.reason')">
                                        <input id="reason" name="reason" class="input" maxlength="500" placeholder="{{ trans('marketplace::app.admin.payouts.hold-placeholder') }}" required>
                                    </x-marketplace::field>

                                    <button type="submit" class="btn btn-danger btn-block">@lang('marketplace::app.admin.payouts.confirm-hold')</button>
                                </form>
                            </details>
                        @endif
                    </div>
                </section>
            @endif

            @include('marketplace::partials.payout-meta')
        </div>
    </div>
@endsection
