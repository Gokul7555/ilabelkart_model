@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.dashboard.title'))

@section('content')
    <x-marketplace::page-header
        icon="dashboard"
        :title="trans('marketplace::app.vendor.dashboard.greeting', ['name' => auth()->guard('vendor')->user()->name])"
        :subtitle="$vendor->company_name"
    >
        <x-slot:actions>
            <x-marketplace::pill :tone="$vendor->status->tone()" class="strong">
                @lang('marketplace::app.vendor-statuses.'.$vendor->status->value)
            </x-marketplace::pill>
        </x-slot>
    </x-marketplace::page-header>

    @unless ($vendor->status->canSell())
        <div class="banner info" style="margin-bottom: 18px">
            <x-marketplace::icon name="info" class="b-icon" />

            <div class="grow">
                <b>@lang('marketplace::app.vendor.dashboard.not-live.title')</b>

                @lang('marketplace::app.vendor.dashboard.not-live.'.$vendor->status->value)
            </div>

            <div class="b-actions">
                <a href="{{ route('vendor.onboarding.index') }}" class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.dashboard.open-onboarding')</a>
            </div>
        </div>
    @endunless

    <div class="kgrid" style="margin-bottom: 18px">
        <div class="hero">
            <div class="stat hero">
                <div class="stat-top">
                    <span class="stat-label">@lang('marketplace::app.vendor.dashboard.stats.earnings')</span>

                    <x-marketplace::icon name="trend" class="stat-icon" />
                </div>

                <div class="stat-value mono">{{ core()->formatBasePrice($stats['order_value_month']) }}</div>

                <div class="stat-cap">@lang('marketplace::app.vendor.dashboard.stats.earnings-caption')</div>

                <div class="hero-bottom">
                    <div style="min-width: 180px; flex: 1">
                        <div class="row-between xs muted">
                            <span>@lang('marketplace::app.vendor.dashboard.stats.onboarding')</span>

                            <span class="mono bold">{{ $progress }}%</span>
                        </div>

                        <div class="progress" style="margin-top: 6px"><span style="width: {{ $progress }}%"></span></div>
                    </div>
                </div>
            </div>
        </div>

        @foreach ([
            ['new-orders', 'inbox', $stats['new_orders'], $stats['new_orders'] ? 'amber' : false],
            ['late-dispatch', 'truck', $stats['late_dispatch'], $stats['late_dispatch'] ? 'red' : false],
            ['low-stock', 'box', $stats['low_stock'], $stats['low_stock'] ? 'amber' : false],
            ['certificates-expiring', 'award', $stats['expiring_certificates'], $stats['expiring_certificates'] ? 'amber' : false],
            ['awaiting-approval', 'clock', $stats['awaiting_approval'], false],
            ['catalog-live', 'catalog', $stats['catalog_live'], false],
        ] as [$key, $icon, $value, $attention])
            <div @class(['stat', 'attn-'.$attention => $attention])>
                <div class="stat-top">
                    <span class="stat-label">@lang('marketplace::app.vendor.dashboard.stats.'.$key)</span>

                    <x-marketplace::icon :name="$icon" class="stat-icon" />
                </div>

                <div class="stat-value mono">{{ $value }}</div>

                <div class="stat-cap">
                    @if ($key === 'catalog-live')
                        @lang('marketplace::app.vendor.dashboard.stats.catalog-breakdown', ['pending' => $stats['catalog_pending'], 'rejected' => $stats['catalog_rejected']])
                    @else
                        @lang('marketplace::app.vendor.dashboard.stats.'.$key.'-caption')
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="split">
        <section class="kcard">
            <div class="kcard-head">
                <h2>@lang('marketplace::app.vendor.dashboard.action-needed')</h2>

                <span class="count-pill">{{ count($actions) }}</span>
            </div>

            @forelse ($actions as $action)
                <div @class(['arow', 'critical' => $action['critical']])>
                    <div class="arow-icon tone-{{ $action['tone'] }}">
                        <x-marketplace::icon :name="$action['critical'] ? 'alert' : 'clock'" />
                    </div>

                    <div class="grow">
                        <div class="arow-title">{{ $action['title'] }}</div>

                        @if ($action['subtitle'])
                            <div class="arow-sub">{{ $action['subtitle'] }}</div>
                        @endif
                    </div>

                    <a href="{{ $action['url'] }}" class="btn {{ $action['critical'] ? 'btn-primary' : 'btn-secondary' }} btn-sm">
                        @lang('marketplace::app.vendor.dashboard.buttons.'.$action['action'])
                    </a>
                </div>
            @empty
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="check" :size="22" /></div>

                    <h4>@lang('marketplace::app.vendor.dashboard.all-clear')</h4>
                </div>
            @endforelse
        </section>

        <section class="kcard">
            <div class="kcard-head">
                <h2>@lang('marketplace::app.vendor.dashboard.recent-sub-orders')</h2>

                @if ($vendor->status->canSell())
                    <a href="{{ route('vendor.orders.index') }}" class="view-all">@lang('marketplace::app.vendor.dashboard.view-all')</a>
                @endif
            </div>

            @forelse ($recent as $subOrder)
                <a href="{{ route('vendor.orders.show', $subOrder->id) }}" class="arow" style="text-decoration: none">
                    <div class="grow">
                        <div class="arow-title mono">{{ $subOrder->increment_id }}</div>

                        <div class="arow-sub">{{ $subOrder->customer_name }} · @lang('marketplace::app.orders.items-count', ['count' => $subOrder->items->sum('qty')])</div>
                    </div>

                    <span class="mono small">{{ core()->formatBasePrice($subOrder->base_grand_total) }}</span>

                    @include('marketplace::partials.sub-order-status', ['subOrder' => $subOrder])
                </a>
            @empty
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="orders" :size="22" /></div>

                    <h4>@lang('marketplace::app.vendor.dashboard.no-orders')</h4>

                    <p class="small">@lang('marketplace::app.vendor.dashboard.no-orders-hint')</p>
                </div>
            @endforelse
        </section>
    </div>
@endsection
