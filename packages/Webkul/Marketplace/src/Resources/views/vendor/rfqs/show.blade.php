@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', $rfq->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.rfqs.index') }}">@lang('marketplace::app.rfq.vendor-title')</a>
        /
        <span aria-current="page">{{ $rfq->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="receipt" :title="$rfq->reference" :subtitle="number_format($rfq->quantity).' pcs · '.trans('marketplace::app.rfq.needed-by').' '.$rfq->needed_by->toFormattedDateString()">
        <x-slot:actions>
            <x-marketplace::pill :tone="$rfq->status->tone()" class="strong">@lang('marketplace::app.rfq-statuses.'.$rfq->status->value)</x-marketplace::pill>

            @if ($quote)
                <x-marketplace::pill :tone="$quote->status->tone()">@lang('marketplace::app.quote-statuses.'.$quote->status->value)</x-marketplace::pill>
            @endif
        </x-slot>
    </x-marketplace::page-header>

    @if ($rfq->accepted_quote_id && $quote?->status?->value === 'accepted')
        <div class="banner success" style="margin-bottom: 16px">
            <x-marketplace::icon name="check" class="b-icon" />

            <div>@lang('marketplace::app.rfq.won-hint')</div>
        </div>
    @endif

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.rfq-spec', ['artworkRoute' => 'vendor.rfqs.artwork'])
        </div>

        <div class="stack-16">
            @if ($rfq->status->isReceiving())
                <section class="card">
                    <div class="card-head">
                        <h3>{{ $quote ? trans('marketplace::app.rfq.update-quote') : trans('marketplace::app.rfq.your-quote') }}</h3>

                        <span class="sub">@lang('marketplace::app.rfq.closes') {{ $rfq->expires_at->diffForHumans() }}</span>
                    </div>

                    <form method="POST" action="{{ route('vendor.rfqs.quote', $rfq->id) }}" class="card-body stack-12" novalidate>
                        @csrf

                        <x-marketplace::field name="unit_price" :label="trans('marketplace::app.rfq.unit-price')" :hint="trans('marketplace::app.rfq.unit-price-hint')">
                            <input id="unit_price" name="unit_price" type="number" step="0.0001" min="0.0001" class="input mono" value="{{ old('unit_price', $quote?->unit_price) }}" required>
                        </x-marketplace::field>

                        <div class="form-grid">
                            <x-marketplace::field name="lead_time_days" :label="trans('marketplace::app.vendor.capabilities.lead-time')">
                                <input id="lead_time_days" name="lead_time_days" type="number" min="1" class="input mono" value="{{ old('lead_time_days', $quote?->lead_time_days ?? auth()->guard('vendor')->user()->vendor->capability?->lead_time_days) }}" required>
                            </x-marketplace::field>

                            <x-marketplace::field name="valid_days" :label="trans('marketplace::app.rfq.valid-days')">
                                <input id="valid_days" name="valid_days" type="number" min="1" max="60" class="input mono" value="{{ old('valid_days', 7) }}" required>
                            </x-marketplace::field>
                        </div>

                        <x-marketplace::field name="note" :label="trans('marketplace::app.rfq.note')">
                            <textarea id="note" name="note" class="textarea" rows="3" placeholder="{{ trans('marketplace::app.rfq.note-placeholder') }}">{{ old('note', $quote?->note) }}</textarea>
                        </x-marketplace::field>

                        <button type="submit" class="btn btn-primary btn-block">{{ $quote ? trans('marketplace::app.rfq.update-quote') : trans('marketplace::app.rfq.send-quote') }}</button>
                    </form>
                </section>

                @unless ($invite->passed_at)
                    <details class="reveal">
                        <summary class="btn btn-ghost btn-block">@lang('marketplace::app.rfq.pass')</summary>

                        <form method="POST" action="{{ route('vendor.rfqs.pass', $rfq->id) }}" class="stack-12">
                            @csrf

                            <input name="reason" class="input" maxlength="500" placeholder="{{ trans('marketplace::app.rfq.pass-placeholder') }}" aria-label="{{ trans('marketplace::app.rfq.pass') }}">

                            <button type="submit" class="btn btn-secondary btn-block">@lang('marketplace::app.rfq.confirm-pass')</button>
                        </form>
                    </details>
                @else
                    <p class="small muted">@lang('marketplace::app.rfq.passed', ['date' => $invite->passed_at->toFormattedDateString()])</p>
                @endunless
            @endif
        </div>
    </div>
@endsection
