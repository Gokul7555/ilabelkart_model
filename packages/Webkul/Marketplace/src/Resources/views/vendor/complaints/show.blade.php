@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', $complaint->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.complaints.index') }}">@lang('marketplace::app.complaints.title')</a>
        /
        <span aria-current="page">{{ $complaint->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="alert" :title="$complaint->reference" :subtitle="$complaint->subOrder->customer_name">
        <x-slot:actions>
            @include('marketplace::partials.complaint-status')

            <a href="{{ route('vendor.orders.show', $complaint->sub_order_id) }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.complaints.open-order')</a>
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.complaint-details', ['photoRoute' => 'vendor.complaints.photo'])
        </div>

        <div class="stack-16">
            @if ($complaint->awaitsVendor())
                <section class="card">
                    <div class="card-head">
                        <h3>@lang('marketplace::app.orders.respond')</h3>

                        <span class="sub">@lang('marketplace::app.complaints.respond-by', ['time' => $complaint->respond_by->diffForHumans()])</span>
                    </div>

                    <div class="card-body stack-16">
                        <form method="POST" action="{{ route('vendor.complaints.accept', $complaint->id) }}" class="stack-12" novalidate>
                            @csrf

                            <div class="field">
                                <span class="label">@lang('marketplace::app.complaints.accept-with')</span>

                                <div class="chips">
                                    @foreach (\Webkul\Marketplace\Models\Complaint::RESOLUTIONS as $resolution)
                                        <label class="chip-check">
                                            <input type="radio" name="resolution" value="{{ $resolution }}" @checked(old('resolution', $complaint->requested_resolution) === $resolution)>

                                            @lang('marketplace::app.complaints.resolutions.'.$resolution)
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <x-marketplace::field name="amount" :label="trans('marketplace::app.complaints.refund-amount')" :hint="trans('marketplace::app.complaints.refund-hint', ['max' => core()->formatBasePrice($maxRefund)])">
                                <input id="amount" name="amount" type="number" step="0.01" min="0.01" max="{{ $maxRefund }}" class="input mono" value="{{ old('amount', $suggestedRefund) }}">
                            </x-marketplace::field>

                            <x-marketplace::field name="note" :label="trans('marketplace::app.orders.reject-note')">
                                <textarea id="note" name="note" class="textarea" rows="2">{{ old('note') }}</textarea>
                            </x-marketplace::field>

                            <button type="submit" class="btn btn-success btn-block">@lang('marketplace::app.complaints.accept')</button>

                            <p class="xs muted">@lang('marketplace::app.complaints.accept-hint')</p>
                        </form>

                        <details class="reveal" @if ($errors->has('note') && old('_dispute')) open @endif>
                            <summary class="btn btn-outline-danger btn-block">@lang('marketplace::app.complaints.dispute')</summary>

                            <form method="POST" action="{{ route('vendor.complaints.dispute', $complaint->id) }}" class="stack-12">
                                @csrf

                                <input type="hidden" name="_dispute" value="1">

                                <x-marketplace::field name="note" :label="trans('marketplace::app.complaints.dispute-reason')">
                                    <textarea id="dispute-note" name="note" class="textarea" rows="3" required placeholder="{{ trans('marketplace::app.complaints.dispute-placeholder') }}"></textarea>
                                </x-marketplace::field>

                                <button type="submit" class="btn btn-danger btn-block">@lang('marketplace::app.complaints.send-to-team')</button>
                            </form>
                        </details>
                    </div>
                </section>
            @elseif ($complaint->status->value === 'disputed')
                <div class="banner info">
                    <x-marketplace::icon name="clock" class="b-icon" />

                    <div>@lang('marketplace::app.complaints.with-team')</div>
                </div>
            @endif

            @if ($complaint->resolution === 'reprint' && ! $complaint->reprint_dispatched_at)
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.complaints.send-reprint')</h3></div>

                    <form method="POST" action="{{ route('vendor.complaints.reprint', $complaint->id) }}" class="card-body stack-12" novalidate>
                        @csrf

                        <x-marketplace::field name="courier" :label="trans('marketplace::app.orders.courier')">
                            <input id="courier" name="courier" class="input" list="couriers" required>

                            <datalist id="couriers">
                                @foreach (config('marketplace.orders.couriers') as $courier)
                                    <option value="{{ $courier }}">
                                @endforeach
                            </datalist>
                        </x-marketplace::field>

                        <x-marketplace::field name="awb" :label="trans('marketplace::app.orders.awb')">
                            <input id="awb" name="awb" class="input mono" required>
                        </x-marketplace::field>

                        <button type="submit" class="btn btn-primary btn-block"><x-marketplace::icon name="truck" :size="15" /> @lang('marketplace::app.complaints.reprint-dispatched')</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
