@props(['product'])

<span class="row" style="gap: 4px; display: inline-flex">
    <x-marketplace::pill :tone="$product->status->tone()">@lang('marketplace::app.product-statuses.'.$product->status->value)</x-marketplace::pill>

    @if ($product->is_hidden)
        <x-marketplace::pill tone="red" :title="trans('marketplace::app.vendor.catalog.hidden-hint')">@lang('marketplace::app.vendor.catalog.hidden')</x-marketplace::pill>
    @elseif ($product->isPublished() && $product->status->value !== 'live' && $product->status->value !== 'paused')
        <x-marketplace::pill tone="green">@lang('marketplace::app.vendor.catalog.still-live')</x-marketplace::pill>
    @endif

    @if ($product->isPublished() && $product->stock === 0)
        <x-marketplace::pill tone="red">@lang('marketplace::app.vendor.catalog.out-of-stock')</x-marketplace::pill>
    @elseif ($product->isPublished() && $product->isLowStock())
        <x-marketplace::pill tone="amber">@lang('marketplace::app.vendor.catalog.low-stock')</x-marketplace::pill>
    @endif
</span>
