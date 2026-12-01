@extends('marketplace::layouts.auth')

@section('title', trans('marketplace::app.auth.forgot.title'))

@section('content')
    <form method="POST" action="{{ route('marketplace.password.email') }}" class="stack-16" novalidate>
        @csrf

        <a href="{{ route('marketplace.login') }}" class="btn btn-ghost btn-sm" style="align-self: flex-start; padding-left: 0">
            <x-marketplace::icon name="arrow-left" :size="14" /> @lang('marketplace::app.auth.back')
        </a>

        <div>
            <h1>@lang('marketplace::app.auth.forgot.title')</h1>

            <p class="muted" style="margin-top: 4px">@lang('marketplace::app.auth.forgot.subtitle')</p>
        </div>

        <x-marketplace::field name="email" :label="trans('marketplace::app.auth.fields.email')">
            <input id="email" name="email" type="email" class="input" value="{{ old('email') }}" required autofocus>
        </x-marketplace::field>

        <button type="submit" class="btn btn-primary btn-lg btn-block">@lang('marketplace::app.auth.forgot.submit')</button>

        <p class="xs muted">@lang('marketplace::app.auth.forgot.buyers') <a href="{{ route('shop.customers.forgot_password.create') }}">@lang('marketplace::app.auth.forgot.buyers-link')</a></p>
    </form>
@endsection
