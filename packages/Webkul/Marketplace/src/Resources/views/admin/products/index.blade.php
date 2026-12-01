@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.products.index.title'))

@section('content')
    <x-marketplace::page-header
        icon="catalog"
        :title="trans('marketplace::app.admin.products.index.title')"
        :subtitle="trans('marketplace::app.admin.products.index.subtitle')"
    >
        <x-slot:actions>
            <form method="GET" class="input-icon">
                <input type="hidden" name="status" value="{{ $status ?? 'all' }}">

                <x-marketplace::icon name="search" :size="15" />

                <input name="search" class="input" style="width: 240px" value="{{ request('search') }}" placeholder="{{ trans('marketplace::app.vendor.catalog.search') }}" aria-label="{{ trans('marketplace::app.vendor.catalog.search') }}">
            </form>
        </x-slot>
    </x-marketplace::page-header>

    @include('marketplace::partials.status-chips', [
        'route' => 'admin.marketplace.products.index',
        'cases' => \Webkul\Marketplace\Enums\ProductStatus::cases(),
        'langPrefix' => 'marketplace::app.product-statuses.',
    ])

    <div class="card">
        @if ($products->isEmpty())
            <div class="empty">
                <div class="e-icon"><x-marketplace::icon name="inbox" :size="22" /></div>

                <h4>@lang('marketplace::app.admin.products.index.empty')</h4>
            </div>
        @else
            <div class="table-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>@lang('marketplace::app.vendor.catalog.product')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                            <th>@lang('marketplace::app.vendor.catalog.spec')</th>
                            <th class="num">@lang('marketplace::app.vendor.catalog.moq')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.submitted')</th>
                            <th>@lang('marketplace::app.vendor.catalog.status')</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="row" style="gap: 10px">
                                        @include('marketplace::partials.thumb', ['product' => $product])

                                        <div>
                                            <div class="t-name">{{ $product->name }}</div>

                                            <div class="t-sub mono">{{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="small">{{ $product->vendor->company_name }}</td>

                                <td class="small">
                                    @lang('marketplace::app.label-types.'.$product->label_type) · {{ $product->size }}
                                </td>

                                <td class="num">{{ number_format($product->moq) }}</td>

                                <td class="small">{{ $product->submitted_at?->diffForHumans() ?? '—' }}</td>

                                <td><x-marketplace::product-status :product="$product" /></td>

                                <td class="right">
                                    <a href="{{ route('admin.marketplace.products.view', $product->id) }}" class="btn btn-secondary btn-xs">@lang('marketplace::app.admin.vendors.index.review')</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('marketplace::partials.pager', ['paginator' => $products])
        @endif
    </div>
@endsection
