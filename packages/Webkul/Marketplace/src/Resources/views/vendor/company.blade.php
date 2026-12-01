@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.company.title'))

@section('content')
    <x-marketplace::page-header
        icon="building"
        :title="trans('marketplace::app.vendor.company.title')"
        :subtitle="trans('marketplace::app.vendor.company.subtitle')"
    />

    <form method="POST" action="{{ route('vendor.company.update') }}" class="card" novalidate>
        @csrf
        @method('PUT')

        <div class="card-body form-grid">
            <x-marketplace::field name="company_name" :label="trans('marketplace::app.auth.fields.company-name')">
                <input id="company_name" name="company_name" class="input" value="{{ old('company_name', $vendor->company_name) }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="legal_name" :label="trans('marketplace::app.vendor.company.legal-name')">
                <input id="legal_name" name="legal_name" class="input" value="{{ old('legal_name', $vendor->legal_name) }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="business_type" :label="trans('marketplace::app.vendor.company.business-type')">
                <select id="business_type" name="business_type" class="select" required>
                    <option value=""></option>

                    @foreach (config('marketplace.business_types') as $type)
                        <option value="{{ $type }}" @selected(old('business_type', $vendor->business_type) === $type)>@lang('marketplace::app.business-types.'.$type)</option>
                    @endforeach
                </select>
            </x-marketplace::field>

            <x-marketplace::field name="phone" :label="trans('marketplace::app.vendor.company.phone')">
                <input id="phone" name="phone" type="tel" class="input" value="{{ old('phone', $vendor->phone) }}" maxlength="10" required>
            </x-marketplace::field>

            <x-marketplace::field name="gstin" :label="trans('marketplace::app.vendor.company.gstin')">
                <input id="gstin" name="gstin" class="input mono" value="{{ old('gstin', $vendor->gstin) }}" maxlength="15" style="text-transform: uppercase" required>
            </x-marketplace::field>

            <x-marketplace::field name="pan" :label="trans('marketplace::app.vendor.company.pan')">
                <input id="pan" name="pan" class="input mono" value="{{ old('pan', $vendor->pan) }}" maxlength="10" style="text-transform: uppercase" required>
            </x-marketplace::field>

            <x-marketplace::field name="address_line1" :label="trans('marketplace::app.vendor.company.address-line1')" class="span-2">
                <input id="address_line1" name="address_line1" class="input" value="{{ old('address_line1', $vendor->address_line1) }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="address_line2" :label="trans('marketplace::app.vendor.company.address-line2')" class="span-2">
                <input id="address_line2" name="address_line2" class="input" value="{{ old('address_line2', $vendor->address_line2) }}">
            </x-marketplace::field>

            <x-marketplace::field name="city" :label="trans('marketplace::app.vendor.company.city')">
                <input id="city" name="city" class="input" value="{{ old('city', $vendor->city) }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="state" :label="trans('marketplace::app.vendor.company.state')">
                <input id="state" name="state" class="input" value="{{ old('state', $vendor->state) }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="pincode" :label="trans('marketplace::app.vendor.company.pincode')">
                <input id="pincode" name="pincode" class="input mono" value="{{ old('pincode', $vendor->pincode) }}" maxlength="6" inputmode="numeric" required>
            </x-marketplace::field>

            <x-marketplace::field name="website" :label="trans('marketplace::app.vendor.company.website')">
                <input id="website" name="website" type="url" class="input" value="{{ old('website', $vendor->website) }}" placeholder="https://">
            </x-marketplace::field>

            <x-marketplace::field name="about" :label="trans('marketplace::app.vendor.company.about')" class="span-2">
                <textarea id="about" name="about" class="textarea" rows="4">{{ old('about', $vendor->about) }}</textarea>
            </x-marketplace::field>
        </div>

        <div class="card-foot">
            <a href="{{ route('vendor.onboarding.index') }}" class="btn btn-secondary">@lang('marketplace::app.common.cancel')</a>

            <button type="submit" class="btn btn-primary">@lang('marketplace::app.common.save')</button>
        </div>
    </form>
@endsection
