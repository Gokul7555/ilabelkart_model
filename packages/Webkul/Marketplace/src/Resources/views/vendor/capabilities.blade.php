@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.capabilities.title'))

@section('content')
    <x-marketplace::page-header
        icon="factory"
        :title="trans('marketplace::app.vendor.capabilities.title')"
        :subtitle="trans('marketplace::app.vendor.capabilities.subtitle')"
    />

    <form method="POST" action="{{ route('vendor.capabilities.update') }}" class="card" novalidate>
        @csrf
        @method('PUT')

        <div class="card-body stack-20">
            @foreach (['print_methods' => 'print-methods', 'materials' => 'materials'] as $field => $key)
                <div class="field">
                    <span class="label">@lang('marketplace::app.vendor.capabilities.'.$key)</span>

                    <div class="chips">
                        @foreach (config('marketplace.'.$field) as $option)
                            <label class="chip-check">
                                <input type="checkbox" name="{{ $field }}[]" value="{{ $option }}" @checked(in_array($option, old($field, $capability?->{$field} ?? [])))>

                                @lang('marketplace::app.'.$key.'.'.$option)
                            </label>
                        @endforeach
                    </div>

                    @error($field)
                        <span class="err">{{ $message }}</span>
                    @enderror
                </div>
            @endforeach

            <div class="form-grid">
                <x-marketplace::field name="max_colors" :label="trans('marketplace::app.vendor.capabilities.max-colors')">
                    <input id="max_colors" name="max_colors" type="number" min="1" class="input" value="{{ old('max_colors', $capability?->max_colors) }}">
                </x-marketplace::field>

                <x-marketplace::field name="lead_time_days" :label="trans('marketplace::app.vendor.capabilities.lead-time')">
                    <input id="lead_time_days" name="lead_time_days" type="number" min="1" class="input" value="{{ old('lead_time_days', $capability?->lead_time_days) }}" required>
                </x-marketplace::field>

                <x-marketplace::field name="min_size_mm" :label="trans('marketplace::app.vendor.capabilities.min-size')">
                    <input id="min_size_mm" name="min_size_mm" type="number" min="1" class="input" value="{{ old('min_size_mm', $capability?->min_size_mm) }}">
                </x-marketplace::field>

                <x-marketplace::field name="max_size_mm" :label="trans('marketplace::app.vendor.capabilities.max-size')">
                    <input id="max_size_mm" name="max_size_mm" type="number" min="1" class="input" value="{{ old('max_size_mm', $capability?->max_size_mm) }}">
                </x-marketplace::field>

                <x-marketplace::field name="monthly_capacity" :label="trans('marketplace::app.vendor.capabilities.monthly-capacity')" :hint="trans('marketplace::app.vendor.capabilities.monthly-capacity-hint')">
                    <input id="monthly_capacity" name="monthly_capacity" type="number" min="1" class="input" value="{{ old('monthly_capacity', $capability?->monthly_capacity) }}" required>
                </x-marketplace::field>

                <x-marketplace::field name="machines" :label="trans('marketplace::app.vendor.capabilities.machines')" :hint="trans('marketplace::app.vendor.capabilities.machines-hint')" class="span-2">
                    <textarea id="machines" name="machines_text" class="textarea" rows="4">{{ old('machines_text', implode("\n", $capability?->machines ?? [])) }}</textarea>
                </x-marketplace::field>
            </div>
        </div>

        <div class="card-foot">
            <button type="submit" class="btn btn-primary">@lang('marketplace::app.common.save')</button>
        </div>
    </form>
@endsection
