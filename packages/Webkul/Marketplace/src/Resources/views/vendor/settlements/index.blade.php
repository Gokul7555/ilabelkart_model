@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.settlements.title'))

@section('content')
    <x-marketplace::page-header icon="wallet" :title="trans('marketplace::app.settlements.title')" :subtitle="trans('marketplace::app.settlements.vendor-subtitle', ['days' => $returnWindowDays])" />

    @if ($vendor->bankAccount?->status?->value !== 'verified')
        <div class="banner warning" style="margin-bottom: 16px">
            <x-marketplace::icon name="bank" class="b-icon" />

            <div>@lang('marketplace::app.settlements.bank-warning')</div>

            <div class="b-actions"><a href="{{ route('vendor.kyc.index') }}#bank" class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.kyc.bank')</a></div>
        </div>
    @endif

    <div class="kgrid" style="margin-bottom: 18px">
        @foreach ([
            ['in-window', 'clock', $inWindow->sum('base_grand_total'), trans('marketplace::app.settlements.tiles.in-window-caption', ['count' => $inWindow->count()])],
            ['eligible', 'check', $eligible->sum('net_amount'), trans('marketplace::app.settlements.tiles.eligible-caption', ['count' => $eligible->count()])],
            ['processing', 'trend', ($summary['in_cycle']['net'] ?? 0) + ($summary['processing']['net'] ?? 0), trans('marketplace::app.settlements.tiles.processing-caption')],
            ['paid', 'wallet', $paidThisMonth, trans('marketplace::app.settlements.tiles.paid-caption')],
        ] as [$key, $icon, $value, $caption])
            <div @class(['stat', 'attn-red' => $key === 'processing' && ($summary['on_hold']['count'] ?? 0)])>
                <div class="stat-top">
                    <span class="stat-label">@lang('marketplace::app.settlements.tiles.'.$key)</span>

                    <x-marketplace::icon :name="$icon" class="stat-icon" />
                </div>

                <div class="stat-value mono" style="font-size: 24px">{{ core()->formatBasePrice($value) }}</div>

                <div class="stat-cap">{{ $caption }}</div>
            </div>
        @endforeach
    </div>

    @if ($summary['on_hold']['count'] ?? 0)
        <div class="banner danger" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div>@lang('marketplace::app.settlements.on-hold-warning', ['count' => $summary['on_hold']['count'], 'amount' => core()->formatBasePrice($summary['on_hold']['net'])])</div>
        </div>
    @endif

    <div class="stack-16">
        @if ($eligible->isNotEmpty())
            <section class="card">
                <div class="card-head">
                    <h3>@lang('marketplace::app.settlements.next-payout')</h3>

                    <span class="sub">@lang('marketplace::app.settlements.next-payout-hint')</span>
                </div>

                @include('marketplace::partials.payout-lines', ['lines' => $eligible])
            </section>
        @endif

        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.settlements.payouts')</h3>

                <div class="fchips" style="margin-left: auto">
                    <a href="{{ route('vendor.settlements.index', ['status' => 'all']) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">@lang('marketplace::app.common.all')</a>

                    @foreach (\Webkul\Marketplace\Enums\PayoutStatus::cases() as $case)
                        <a href="{{ route('vendor.settlements.index', ['status' => $case->value]) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">
                            @lang('marketplace::app.payout-statuses.'.$case->value)

                            <span class="n">{{ $summary[$case->value]['count'] ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($payouts->isEmpty())
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="wallet" :size="22" /></div>

                    <h4>@lang('marketplace::app.settlements.no-payouts')</h4>
                </div>
            @else
                @include('marketplace::partials.payout-table', ['viewRoute' => 'vendor.settlements.show', 'showVendor' => false])
            @endif
        </section>
    </div>
@endsection
