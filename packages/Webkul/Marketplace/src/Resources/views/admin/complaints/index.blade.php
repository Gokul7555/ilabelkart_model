@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.complaints.title'))

@section('content')
    <x-marketplace::page-header icon="alert" :title="trans('marketplace::app.admin.complaints.title')" :subtitle="trans('marketplace::app.admin.complaints.subtitle')" />

    @include('marketplace::partials.complaint-chips', ['route' => 'admin.marketplace.complaints.index'])

    @include('marketplace::partials.complaint-table', ['showVendor' => true, 'viewRoute' => 'admin.marketplace.complaints.view'])
@endsection
