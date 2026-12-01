@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.complaints.title'))

@section('content')
    <x-marketplace::page-header icon="alert" :title="trans('marketplace::app.complaints.title')" :subtitle="trans('marketplace::app.complaints.vendor-subtitle', ['hours' => app(\Webkul\Marketplace\Services\MarketplaceSettings::class)->complaintResponseHours()])" />

    @include('marketplace::partials.complaint-chips', ['route' => 'vendor.complaints.index'])

    @include('marketplace::partials.complaint-table', ['showVendor' => false, 'viewRoute' => 'vendor.complaints.show'])
@endsection
