@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.orders.title'))

@section('content')
    <x-marketplace::page-header icon="orders" :title="trans('marketplace::app.admin.orders.title')" :subtitle="trans('marketplace::app.admin.orders.subtitle')">
        <x-slot:actions>
            <form method="GET" class="row">
                <input type="hidden" name="status" value="{{ $status }}">

                <select name="vendor_id" class="select" style="width: 200px" onchange="this.form.submit()" aria-label="{{ trans('marketplace::app.admin.vendors.index.vendor') }}">
                    <option value="">@lang('marketplace::app.admin.orders.all-vendors')</option>

                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" @selected($vendorId === $vendor->id)>{{ $vendor->company_name }}</option>
                    @endforeach
                </select>

                <div class="input-icon">
                    <x-marketplace::icon name="search" :size="15" />

                    <input name="search" class="input" style="width: 220px" value="{{ request('search') }}" placeholder="{{ trans('marketplace::app.orders.search') }}" aria-label="{{ trans('marketplace::app.orders.search') }}">
                </div>
            </form>
        </x-slot>
    </x-marketplace::page-header>

    @include('marketplace::partials.order-chips', ['route' => 'admin.marketplace.orders.index', 'extra' => array_filter(['vendor_id' => $vendorId])])

    @include('marketplace::partials.sub-order-table', ['showVendor' => true, 'viewRoute' => 'admin.marketplace.orders.view'])
@endsection
