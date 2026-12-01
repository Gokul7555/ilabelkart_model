@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.orders.title'))

@section('content')
    <x-marketplace::page-header icon="orders" :title="trans('marketplace::app.orders.title')" :subtitle="trans('marketplace::app.orders.vendor-subtitle', ['hours' => app(\Webkul\Marketplace\Services\MarketplaceSettings::class)->acceptWithinHours()])">
        <x-slot:actions>
            <form method="GET" class="input-icon">
                <input type="hidden" name="status" value="{{ $status }}">

                <x-marketplace::icon name="search" :size="15" />

                <input name="search" class="input" style="width: 240px" value="{{ request('search') }}" placeholder="{{ trans('marketplace::app.orders.search') }}" aria-label="{{ trans('marketplace::app.orders.search') }}">
            </form>
        </x-slot>
    </x-marketplace::page-header>

    @include('marketplace::partials.order-chips', ['route' => 'vendor.orders.index', 'extra' => []])

    @include('marketplace::partials.sub-order-table', ['showVendor' => false, 'viewRoute' => 'vendor.orders.show'])
@endsection
