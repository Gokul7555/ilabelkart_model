@extends('marketplace::layouts.auth')

@section('title', trans('marketplace::app.auth.login.title'))

@section('content')
    <form method="POST" action="{{ route('marketplace.login.store') }}" class="stack-16" novalidate>
        @csrf

        <div>
            <h1>@lang('marketplace::app.auth.login.title')</h1>

            <p class="muted" style="margin-top: 4px">@lang('marketplace::app.auth.login.subtitle')</p>
        </div>

        <div class="field">
            <label for="email">@lang('marketplace::app.auth.fields.email')</label>

            <div class="input-icon">
                <x-marketplace::icon name="mail" :size="15" />

                <input id="email" name="email" type="email" class="input" autocomplete="username" value="{{ old('email') }}" placeholder="you@company.in" required autofocus>
            </div>
        </div>

        <div class="field">
            <div class="row-between">
                <label for="password">@lang('marketplace::app.auth.fields.password')</label>

                <a href="{{ route('marketplace.password.request') }}" class="xs bold">@lang('marketplace::app.auth.login.forgot')</a>
            </div>

            <div class="input-icon">
                <x-marketplace::icon name="lock" :size="15" />

                <input id="password" name="password" type="password" class="input" autocomplete="current-password" placeholder="••••••••" required>
            </div>
        </div>

        <label class="check">
            <input type="checkbox" name="remember" value="1">

            <span class="small">@lang('marketplace::app.auth.login.remember')</span>
        </label>

        <button type="submit" class="btn btn-primary btn-lg btn-block">@lang('marketplace::app.auth.login.submit')</button>

        <div class="small muted" style="text-align: center">
            @lang('marketplace::app.auth.login.new-here')

            <a href="{{ route('shop.customers.register.index') }}" class="bold">@lang('marketplace::app.auth.login.buyer-account')</a>

            @lang('marketplace::app.auth.login.or')

            <a href="{{ route('marketplace.register') }}" class="bold">@lang('marketplace::app.auth.login.become-vendor')</a>
        </div>

        <div class="small muted" style="text-align: center">
            @lang('marketplace::app.auth.login.team')

            <a href="{{ route('admin.session.create') }}" class="bold">@lang('marketplace::app.auth.login.admin-console')</a>
        </div>
    </form>
@endsection
