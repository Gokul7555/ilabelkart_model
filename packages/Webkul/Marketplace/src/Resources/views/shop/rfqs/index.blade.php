@extends('marketplace::layouts.panel', ['panel' => 'buyer'])

@section('title', trans('marketplace::app.rfq.title'))

@section('content')
    <x-marketplace::page-header icon="receipt" :title="trans('marketplace::app.rfq.title')" :subtitle="trans('marketplace::app.rfq.subtitle')">
        <x-slot:actions>
            <a href="{{ route('marketplace.rfqs.create') }}" class="btn btn-primary"><x-marketplace::icon name="plus" :size="15" /> @lang('marketplace::app.rfq.nav.new')</a>
        </x-slot>
    </x-marketplace::page-header>

    @include('marketplace::partials.rfq-chips', ['route' => 'marketplace.rfqs.index'])

    @include('marketplace::partials.rfq-table', ['showBuyer' => false, 'viewRoute' => 'marketplace.rfqs.show'])
@endsection
