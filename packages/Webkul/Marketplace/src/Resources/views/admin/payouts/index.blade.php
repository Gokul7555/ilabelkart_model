@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.payouts.title'))

@section('content')
    <x-marketplace::page-header icon="wallet" :title="trans('marketplace::app.admin.payouts.title')" :subtitle="trans('marketplace::app.admin.payouts.subtitle')">
        <x-slot:actions>
            @if (bouncer()->hasPermission('marketplace.payouts.manage'))
                <form method="POST" action="{{ route('admin.marketplace.payouts.run_cycle') }}" data-confirm="{{ trans('marketplace::app.admin.payouts.run-confirm') }}">
                    @csrf

                    <button type="submit" class="btn btn-primary">@lang('marketplace::app.admin.payouts.run-cycle')</button>
                </form>
            @endif

            <a href="{{ route('admin.configuration.index', ['slug' => 'marketplace', 'slug2' => 'settings']) }}" class="btn btn-secondary">@lang('marketplace::app.admin.payouts.settings')</a>
        </x-slot>
    </x-marketplace::page-header>

    <div class="kgrid" style="margin-bottom: 18px">
        <div class="stat">
            <div class="stat-top"><span class="stat-label">@lang('marketplace::app.admin.payouts.next-cycle')</span><x-marketplace::icon name="clock" class="stat-icon" /></div>

            <div class="stat-value mono" style="font-size: 24px">{{ core()->formatBasePrice($unsettled->sum('net_amount')) }}</div>

            <div class="stat-cap">@lang('marketplace::app.admin.payouts.next-cycle-caption', ['lines' => $unsettled->count(), 'vendors' => $unsettled->pluck('vendor_id')->unique()->count()])</div>
        </div>

        @foreach (\Webkul\Marketplace\Enums\PayoutStatus::cases() as $case)
            <div @class(['stat', 'attn-red' => $case->value === 'on_hold' && ($summary['on_hold']['count'] ?? 0)])>
                <div class="stat-top"><span class="stat-label">@lang('marketplace::app.payout-statuses.'.$case->value)</span></div>

                <div class="stat-value mono" style="font-size: 24px">{{ core()->formatBasePrice($summary[$case->value]['net'] ?? 0) }}</div>

                <div class="stat-cap">@lang('marketplace::app.admin.payouts.count', ['count' => $summary[$case->value]['count'] ?? 0])</div>
            </div>
        @endforeach
    </div>

    <div class="split wide-left">
        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.settlements.payouts')</h3>

                <div class="fchips" style="margin-left: auto">
                    <a href="{{ route('admin.marketplace.payouts.index', ['status' => 'all']) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">@lang('marketplace::app.common.all')</a>

                    @foreach (\Webkul\Marketplace\Enums\PayoutStatus::cases() as $case)
                        <a href="{{ route('admin.marketplace.payouts.index', ['status' => $case->value]) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">@lang('marketplace::app.payout-statuses.'.$case->value)</a>
                    @endforeach
                </div>
            </div>

            @if ($payouts->isEmpty())
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="wallet" :size="22" /></div>

                    <h4>@lang('marketplace::app.settlements.no-payouts')</h4>
                </div>
            @else
                @include('marketplace::partials.payout-table', ['viewRoute' => 'admin.marketplace.payouts.view', 'showVendor' => true])
            @endif
        </section>

        <div class="stack-16">
            <section class="card">
                <div class="card-head">
                    <h3>@lang('marketplace::app.admin.payouts.refunds-due')</h3>

                    <span class="count-pill">{{ $refundsDue->count() }}</span>
                </div>

                <div class="card-body stack-12">
                    @forelse ($refundsDue as $subOrder)
                        <a href="{{ route('admin.marketplace.orders.view', $subOrder->id) }}" class="arow" style="text-decoration: none">
                            <div class="grow">
                                <div class="arow-title mono">{{ $subOrder->increment_id }}</div>

                                <div class="arow-sub">{{ $subOrder->vendor->company_name }} → {{ $subOrder->customer_name }}</div>
                            </div>

                            <span class="mono small">{{ core()->formatBasePrice($subOrder->refund_amount) }}</span>
                        </a>
                    @empty
                        <p class="small muted">@lang('marketplace::app.admin.payouts.no-refunds')</p>
                    @endforelse
                </div>
            </section>

            @if (bouncer()->hasPermission('marketplace.payouts.manage'))
                <section class="card">
                    <div class="card-head">
                        <h3>@lang('marketplace::app.admin.payouts.adjustment')</h3>
                    </div>

                    <form method="POST" action="{{ route('admin.marketplace.payouts.adjustments.store') }}" class="card-body stack-12" novalidate>
                        @csrf

                        <x-marketplace::field name="vendor_id" :label="trans('marketplace::app.admin.vendors.index.vendor')">
                            <select id="vendor_id" name="vendor_id" class="select" required>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->company_name }}</option>
                                @endforeach
                            </select>
                        </x-marketplace::field>

                        <x-marketplace::field name="amount" :label="trans('marketplace::app.admin.payouts.amount')" :hint="trans('marketplace::app.admin.payouts.amount-hint')">
                            <input id="amount" name="amount" type="number" step="0.01" class="input mono" value="{{ old('amount') }}" required>
                        </x-marketplace::field>

                        <x-marketplace::field name="description" :label="trans('marketplace::app.admin.payouts.description')">
                            <input id="description" name="description" class="input" value="{{ old('description') }}" maxlength="191" required>
                        </x-marketplace::field>

                        <button type="submit" class="btn btn-secondary btn-block">@lang('marketplace::app.admin.payouts.add-adjustment')</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
