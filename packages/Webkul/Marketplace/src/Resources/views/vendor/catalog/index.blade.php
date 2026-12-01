@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.catalog.title'))

@section('content')
    <x-marketplace::page-header
        icon="catalog"
        :title="trans('marketplace::app.vendor.catalog.title')"
        :subtitle="trans('marketplace::app.vendor.catalog.subtitle')"
    >
        <x-slot:actions>
            <form method="GET" class="input-icon">
                <input type="hidden" name="status" value="{{ $status }}">

                <x-marketplace::icon name="search" :size="15" />

                <input name="search" class="input" style="width: 220px" value="{{ request('search') }}" placeholder="{{ trans('marketplace::app.vendor.catalog.search') }}" aria-label="{{ trans('marketplace::app.vendor.catalog.search') }}">
            </form>

            <a href="{{ route('vendor.catalog.create') }}" class="btn btn-primary">
                <x-marketplace::icon name="plus" :size="15" /> @lang('marketplace::app.vendor.catalog.add')
            </a>
        </x-slot>
    </x-marketplace::page-header>

    @include('marketplace::partials.status-chips', [
        'route' => 'vendor.catalog.index',
        'cases' => \Webkul\Marketplace\Enums\ProductStatus::cases(),
        'langPrefix' => 'marketplace::app.product-statuses.',
    ])

    <div class="card">
        @if ($products->isEmpty())
            <div class="empty">
                <div class="e-icon"><x-marketplace::icon name="catalog" :size="22" /></div>

                <h4>@lang('marketplace::app.vendor.catalog.empty')</h4>

                <p class="small">@lang('marketplace::app.vendor.catalog.empty-hint')</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>@lang('marketplace::app.vendor.catalog.product')</th>
                            <th>@lang('marketplace::app.vendor.catalog.spec')</th>
                            <th class="num">@lang('marketplace::app.vendor.catalog.moq')</th>
                            <th class="num">@lang('marketplace::app.vendor.catalog.price-from')</th>
                            <th class="num">@lang('marketplace::app.vendor.catalog.stock')</th>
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
                                            <a href="{{ route('vendor.catalog.show', $product->id) }}" class="t-name">{{ $product->name }}</a>

                                            <div class="t-sub mono">{{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="small">
                                    @lang('marketplace::app.label-types.'.$product->label_type) · @lang('marketplace::app.materials.'.$product->material)

                                    <div class="t-sub">{{ $product->size }}</div>
                                </td>

                                <td class="num">{{ number_format($product->moq) }}</td>

                                <td class="num">{{ core()->formatBasePrice($product->tiers()[count($product->tiers()) - 1]['price'] ?? 0) }}</td>

                                <td class="num">{{ number_format($product->stock) }}</td>

                                <td><x-marketplace::product-status :product="$product" /></td>

                                <td class="right nowrap">
                                    @if ($product->status->isEditable())
                                        <a href="{{ route('vendor.catalog.edit', $product->id) }}" class="btn btn-secondary btn-xs">
                                            <x-marketplace::icon name="edit" :size="12" /> @lang('marketplace::app.vendor.catalog.edit-spec')
                                        </a>
                                    @endif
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
