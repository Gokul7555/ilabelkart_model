@extends('marketplace::layouts.auth')

@section('title', trans('marketplace::app.auth.reset.title'))

@section('content')
    <form method="POST" action="{{ route('marketplace.password.update') }}" class="stack-16" novalidate>
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <h1>@lang('marketplace::app.auth.reset.title')</h1>

        <x-marketplace::field name="email" :label="trans('marketplace::app.auth.fields.email')">
            <input id="email" name="email" type="email" class="input" value="{{ old('email', $email) }}" required>
        </x-marketplace::field>

        <x-marketplace::field name="password" :label="trans('marketplace::app.auth.fields.new-password')" :hint="trans('marketplace::app.auth.fields.password-hint')">
            <input id="password" name="password" type="password" class="input" autocomplete="new-password" required>
        </x-marketplace::field>

        <x-marketplace::field name="password_confirmation" :label="trans('marketplace::app.auth.fields.confirm-password')">
            <input id="password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" required>
        </x-marketplace::field>

        <button type="submit" class="btn btn-primary btn-lg btn-block">@lang('marketplace::app.auth.reset.submit')</button>
    </form>
@endsection
