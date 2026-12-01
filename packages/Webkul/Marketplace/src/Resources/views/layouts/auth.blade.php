@extends('marketplace::layouts.base')

@section('body')
    <div class="auth-page">
        <aside class="auth-hero">
            <a href="{{ route('shop.home.index') }}" style="text-decoration: none">
                <x-marketplace::logo :size="24" />
            </a>

            <div class="stack-12">
                <h2>@lang('marketplace::app.auth.hero.title-start') <em>@lang('marketplace::app.auth.hero.title-accent')</em> @lang('marketplace::app.auth.hero.title-end')</h2>

                <p class="lead">@lang('marketplace::app.auth.hero.lead')</p>
            </div>

            <div class="features stack-16">
                @foreach (['verified' => 'shield', 'orders' => 'receipt', 'payouts' => 'wallet'] as $feature => $icon)
                    <div class="auth-feature">
                        <div class="af-icon">
                            <x-marketplace::icon :name="$icon" :size="17" />
                        </div>

                        <div>
                            <b>@lang('marketplace::app.auth.hero.features.'.$feature.'.title')</b>

                            @lang('marketplace::app.auth.hero.features.'.$feature.'.body')
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="xs" style="color: var(--header-ink-2); margin-top: auto">
                © {{ date('Y') }} ilabelkart
            </div>
        </aside>

        <div class="auth-panel">
            <div class="auth-card stack-16">
                <x-marketplace::flash />

                @yield('content')
            </div>
        </div>
    </div>
@endsection
