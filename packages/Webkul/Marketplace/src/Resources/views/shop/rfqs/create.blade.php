@extends('marketplace::layouts.panel', ['panel' => 'buyer'])

@section('title', trans('marketplace::app.rfq.nav.new'))

@section('content')
    <x-marketplace::page-header icon="plus" :title="trans('marketplace::app.rfq.nav.new')" :subtitle="trans('marketplace::app.rfq.create-subtitle', ['days' => app(\Webkul\Marketplace\Services\MarketplaceSettings::class)->rfqExpiryDays()])" />

    <form method="POST" action="{{ route('marketplace.rfqs.store') }}" enctype="multipart/form-data" class="card" novalidate>
        @csrf

        <div class="card-body form-grid">
            <x-marketplace::field name="label_type" :label="trans('marketplace::app.vendor.catalog.label-type')">
                <select id="label_type" name="label_type" class="select" required>
                    @foreach (config('marketplace.label_types') as $type)
                        <option value="{{ $type }}" @selected(old('label_type') === $type)>@lang('marketplace::app.label-types.'.$type)</option>
                    @endforeach
                </select>
            </x-marketplace::field>

            <x-marketplace::field name="material" :label="trans('marketplace::app.vendor.catalog.material')">
                <select id="material" name="material" class="select" required>
                    @foreach (config('marketplace.materials') as $material)
                        <option value="{{ $material }}" @selected(old('material') === $material)>@lang('marketplace::app.materials.'.$material)</option>
                    @endforeach
                </select>
            </x-marketplace::field>

            <x-marketplace::field name="width_mm" :label="trans('marketplace::app.rfq.width')">
                <input id="width_mm" name="width_mm" type="number" min="1" class="input mono" value="{{ old('width_mm') }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="height_mm" :label="trans('marketplace::app.rfq.height')">
                <input id="height_mm" name="height_mm" type="number" min="1" class="input mono" value="{{ old('height_mm') }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="quantity" :label="trans('marketplace::app.rfq.quantity')" :hint="trans('marketplace::app.rfq.quantity-hint')">
                <input id="quantity" name="quantity" type="number" min="100" class="input mono" value="{{ old('quantity') }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="needed_by" :label="trans('marketplace::app.rfq.needed-by')">
                <input id="needed_by" name="needed_by" type="date" min="{{ now()->addDay()->toDateString() }}" class="input" value="{{ old('needed_by') }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="print_method" :label="trans('marketplace::app.rfq.print-method')">
                <select id="print_method" name="print_method" class="select">
                    <option value="">@lang('marketplace::app.rfq.any')</option>

                    @foreach (config('marketplace.print_methods') as $method)
                        <option value="{{ $method }}" @selected(old('print_method') === $method)>@lang('marketplace::app.print-methods.'.$method)</option>
                    @endforeach
                </select>
            </x-marketplace::field>

            <x-marketplace::field name="finish" :label="trans('marketplace::app.vendor.catalog.finish')">
                <select id="finish" name="finish" class="select">
                    <option value="">@lang('marketplace::app.rfq.any')</option>

                    @foreach (config('marketplace.finishes') as $finish)
                        <option value="{{ $finish }}" @selected(old('finish') === $finish)>@lang('marketplace::app.finishes.'.$finish)</option>
                    @endforeach
                </select>
            </x-marketplace::field>

            <x-marketplace::field name="colors" :label="trans('marketplace::app.rfq.colors')">
                <input id="colors" name="colors" type="number" min="1" max="64" class="input mono" value="{{ old('colors') }}">
            </x-marketplace::field>

            <x-marketplace::field name="artwork" :label="trans('marketplace::app.rfq.artwork')" :hint="trans('marketplace::app.rfq.artwork-hint')">
                <input id="artwork" type="file" name="artwork[]" accept=".pdf,.png,.jpg,.jpeg,.ai,.eps,.svg,.zip" multiple>
            </x-marketplace::field>

            <x-marketplace::field name="description" :label="trans('marketplace::app.vendor.catalog.description')" class="span-2">
                <textarea id="description" name="description" class="textarea" rows="4" placeholder="{{ trans('marketplace::app.rfq.description-placeholder') }}">{{ old('description') }}</textarea>
            </x-marketplace::field>
        </div>

        <div class="card-foot">
            <a href="{{ route('marketplace.rfqs.index') }}" class="btn btn-secondary">@lang('marketplace::app.common.cancel')</a>

            <button type="submit" class="btn btn-primary">@lang('marketplace::app.rfq.send')</button>
        </div>
    </form>
@endsection
