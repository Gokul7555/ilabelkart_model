@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.rfqs.title'))

@section('content')
    <x-marketplace::page-header icon="receipt" :title="trans('marketplace::app.admin.rfqs.title')" :subtitle="trans('marketplace::app.admin.rfqs.subtitle')" />

    @include('marketplace::partials.rfq-chips', ['route' => 'admin.marketplace.rfqs.index'])

    @include('marketplace::partials.rfq-table', ['showBuyer' => true, 'viewRoute' => 'admin.marketplace.rfqs.view'])
@endsection
