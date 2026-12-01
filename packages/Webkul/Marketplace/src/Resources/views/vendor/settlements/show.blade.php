@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', $payout->reference)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.settlements.index') }}">@lang('marketplace::app.settlements.title')</a>
        /
        <span aria-current="page">{{ $payout->reference }}</span>
    </nav>

    <x-marketplace::page-header icon="wallet" :title="$payout->reference" :subtitle="trans('marketplace::app.settlements.cycle-of', ['date' => $payout->period_end->toFormattedDateString()])">
        <x-slot:actions>
            @include('marketplace::partials.payout-status')

            <a href="{{ route('vendor.settlements.statement', $payout->id) }}" class="btn btn-secondary btn-sm">
                <x-marketplace::icon name="download" :size="14" /> @lang('marketplace::app.settlements.download-statement')
            </a>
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

            @include('marketplace::partials.payout-meta')
        </div>
    </div>
@endsection
