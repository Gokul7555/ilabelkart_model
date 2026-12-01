@extends('marketplace::layouts.auth')

@section('title', trans('marketplace::app.auth.register.title'))

@section('content')
    <form method="POST" action="{{ route('marketplace.register.store') }}" class="stack-16" novalidate>
        @csrf

        <div>
            <h1>@lang('marketplace::app.auth.register.title')</h1>

            <p class="muted" style="margin-top: 4px">@lang('marketplace::app.auth.register.subtitle')</p>
        </div>

        <div class="tabs block" role="tablist">
            <a href="{{ route('shop.customers.register.index') }}" class="tab" style="flex: 1; justify-content: center">
                @lang('marketplace::app.auth.register.as-buyer')
            </a>

            <span class="tab active" style="flex: 1; justify-content: center" aria-selected="true">
                @lang('marketplace::app.auth.register.as-vendor')
            </span>
        </div>

        <div class="form-grid">
            <x-marketplace::field name="company_name" :label="trans('marketplace::app.auth.fields.company-name')" class="span-2">
                <input id="company_name" name="company_name" class="input @error('company_name') invalid @enderror" value="{{ old('company_name') }}" required>
            </x-marketplace::field>

            <x-marketplace::field name="gstin" :label="trans('marketplace::app.auth.fields.gstin-optional')" :hint="trans('marketplace::app.auth.fields.gstin-hint')" class="span-2">
                <input id="gstin" name="gstin" class="input mono @error('gstin') invalid @enderror" value="{{ old('gstin') }}" maxlength="15" style="text-transform: uppercase">
            </x-marketplace::field>

            <x-marketplace::field name="name" :label="trans('marketplace::app.auth.fields.name')" class="span-2">
                <input id="name" name="name" class="input @error('name') invalid @enderror" value="{{ old('name') }}" autocomplete="name" required>
            </x-marketplace::field>

            <x-marketplace::field name="email" :label="trans('marketplace::app.auth.fields.work-email')">
                <input id="email" name="email" type="email" class="input @error('email') invalid @enderror" value="{{ old('email') }}" autocomplete="email" required>
            </x-marketplace::field>

            <x-marketplace::field name="mobile" :label="trans('marketplace::app.auth.fields.mobile')">
                <input id="mobile" name="mobile" type="tel" class="input @error('mobile') invalid @enderror" value="{{ old('mobile') }}" maxlength="10" inputmode="numeric" autocomplete="tel-national" required>
            </x-marketplace::field>

            <x-marketplace::field name="password" :label="trans('marketplace::app.auth.fields.password')" :hint="trans('marketplace::app.auth.fields.password-hint')">
                <input id="password" name="password" type="password" class="input @error('password') invalid @enderror" autocomplete="new-password" required>
            </x-marketplace::field>

            <x-marketplace::field name="password_confirmation" :label="trans('marketplace::app.auth.fields.confirm-password')">
                <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required>
            </x-marketplace::field>
        </div>

        <label class="check">
            <input type="checkbox" name="terms" value="1" @checked(old('terms'))>

            <span class="small">@lang('marketplace::app.auth.register.terms')</span>
        </label>

        <button type="submit" class="btn btn-primary btn-lg btn-block">@lang('marketplace::app.auth.register.submit')</button>

        <div class="small muted" style="text-align: center">
            @lang('marketplace::app.auth.register.have-account')

            <a href="{{ route('marketplace.login') }}" class="bold">@lang('marketplace::app.auth.login.submit')</a>
        </div>
    </form>
@endsection
