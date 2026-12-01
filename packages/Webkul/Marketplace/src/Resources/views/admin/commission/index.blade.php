@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.commission.title'))

@section('content')
    <x-marketplace::page-header icon="receipt" :title="trans('marketplace::app.admin.commission.title')" :subtitle="trans('marketplace::app.admin.commission.subtitle')">
        <x-slot:actions>
            <a href="{{ route('admin.configuration.index', ['slug' => 'marketplace', 'slug2' => 'settings']) }}" class="btn btn-secondary">@lang('marketplace::app.admin.payouts.settings')</a>
        </x-slot>
    </x-marketplace::page-header>

    <div class="kgrid" style="margin-bottom: 18px">
        @foreach ([
            ['default-rate', $settings->defaultCommissionRate().'%'],
            ['tds-rate', $settings->tdsRate().'%'],
            ['return-window', trans('marketplace::app.admin.commission.days', ['days' => $settings->returnWindowDays()])],
            ['cycle', trans('marketplace::app.configuration.payouts.cycles.'.$settings->get('payouts.cycle'))],
        ] as [$key, $value])
            <div class="stat">
                <div class="stat-top"><span class="stat-label">@lang('marketplace::app.admin.commission.tiles.'.$key)</span></div>

                <div class="stat-value mono" style="font-size: 26px">{{ $value }}</div>
            </div>
        @endforeach
    </div>

    <div class="split wide-left">
        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.admin.commission.category-rules')</h3>

                <span class="sub">@lang('marketplace::app.admin.commission.precedence')</span>
            </div>

            @if ($rules->isEmpty())
                <div class="empty small">@lang('marketplace::app.admin.commission.no-rules')</div>
            @else
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>@lang('marketplace::app.vendor.catalog.category')</th>
                            <th class="num">@lang('marketplace::app.admin.commission.rate')</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rules as $rule)
                            <tr>
                                <td>{{ $rule->category?->name }}</td>
                                <td class="num">{{ rtrim(rtrim(number_format($rule->rate, 2), '0'), '.') }}%</td>
                                <td class="right">
                                    <form method="POST" action="{{ route('admin.marketplace.commission.rules.destroy', $rule->id) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-ghost btn-xs">@lang('marketplace::app.vendor.catalog.delete')</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <form method="POST" action="{{ route('admin.marketplace.commission.rules.store') }}" class="card-foot" style="justify-content: flex-start; flex-wrap: wrap" novalidate>
                @csrf

                <select name="category_id" class="select" style="width: 240px" aria-label="{{ trans('marketplace::app.vendor.catalog.category') }}" required>
                    @foreach ($categories as $root)
                        @foreach ($root->children as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    @endforeach
                </select>

                <input name="rate" type="number" step="0.01" min="0" max="100" class="input mono" style="width: 120px" placeholder="%" aria-label="{{ trans('marketplace::app.admin.commission.rate') }}" required>

                <button type="submit" class="btn btn-primary btn-sm">@lang('marketplace::app.admin.commission.save-rule')</button>
            </form>
        </section>

        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.admin.commission.vendor-overrides')</h3>
            </div>

            <div class="card-body stack-12">
                @forelse ($vendorOverrides as $vendor)
                    <div class="row-between small">
                        <a href="{{ route('admin.marketplace.vendors.view', $vendor->id) }}">{{ $vendor->company_name }}</a>

                        <span class="mono bold">{{ rtrim(rtrim(number_format($vendor->commission_rate, 2), '0'), '.') }}%</span>
                    </div>
                @empty
                    <p class="small muted">@lang('marketplace::app.admin.commission.no-overrides')</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
