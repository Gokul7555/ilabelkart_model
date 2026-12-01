@extends('marketplace::layouts.auth')

@section('title', trans('marketplace::app.auth.verify.title'))

@section('content')
    <div>
        <h1>@lang('marketplace::app.auth.verify.title')</h1>

        <p class="muted" style="margin-top: 4px">@lang('marketplace::app.auth.verify.subtitle')</p>
    </div>

    @foreach (['email' => ['mail', $user->email], 'mobile' => ['phone', '+91 '.$user->mobile]] as $channel => [$icon, $target])
        @php($verified = $user->{$channel.'_verified_at'} !== null)

        <div @class(['verify-card stack-12', 'ok' => $verified])>
            <div class="row">
                <div class="icon-chip">
                    <x-marketplace::icon :name="$icon" />
                </div>

                <div class="grow">
                    <div class="bold">@lang('marketplace::app.auth.verify.'.$channel)</div>

                    <div class="small muted">{{ $target }}</div>
                </div>

                @if ($verified)
                    <x-marketplace::pill tone="green">
                        <x-marketplace::icon name="check" :size="12" /> @lang('marketplace::app.auth.verify.verified')
                    </x-marketplace::pill>
                @endif
            </div>

            @unless ($verified)
                <form method="POST" action="{{ route('vendor.verify.store', $channel) }}" class="row">
                    @csrf

                    <input name="code" class="input otp-input grow" inputmode="numeric" autocomplete="one-time-code" maxlength="{{ config('marketplace.otp.length') }}" placeholder="••••••" aria-label="{{ trans('marketplace::app.auth.verify.code') }}" required>

                    <button type="submit" class="btn btn-primary">@lang('marketplace::app.auth.verify.submit')</button>
                </form>

                <form method="POST" action="{{ route('vendor.verify.send', $channel) }}">
                    @csrf

                    <button type="submit" class="btn btn-ghost btn-sm" style="padding-left: 0">@lang('marketplace::app.auth.verify.resend')</button>
                </form>
            @endunless
        </div>
    @endforeach

    <form method="POST" action="{{ route('vendor.session.destroy') }}">
        @csrf

        <button type="submit" class="btn btn-ghost btn-sm btn-block">@lang('marketplace::app.layout.sign-out')</button>
    </form>
@endsection
