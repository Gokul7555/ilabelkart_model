@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.onboarding.title'))

@section('content')
    <x-marketplace::page-header
        icon="checklist"
        :title="trans('marketplace::app.vendor.onboarding.title')"
        :subtitle="trans('marketplace::app.vendor.onboarding.subtitle')"
    >
        <x-slot:actions>
            <x-marketplace::pill :tone="$vendor->status->tone()" class="strong">
                @lang('marketplace::app.vendor-statuses.'.$vendor->status->value)
            </x-marketplace::pill>
        </x-slot>
    </x-marketplace::page-header>

    @if ($vendor->review_note && in_array($vendor->status->value, ['changes_requested', 'rejected']))
        <div class="banner {{ $vendor->status->value === 'rejected' ? 'danger' : 'warning' }}" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div>
                <b>@lang('marketplace::app.vendor.onboarding.note-from-team')</b>

                {{ $vendor->review_note }}
            </div>
        </div>
    @elseif ($vendor->status->value === 'under_review')
        <div class="banner info" style="margin-bottom: 16px">
            <x-marketplace::icon name="clock" class="b-icon" />

            <div>@lang('marketplace::app.vendor.onboarding.under-review', ['date' => $vendor->submitted_at?->toDayDateTimeString()])</div>
        </div>
    @elseif ($vendor->status->canSell())
        <div class="banner success" style="margin-bottom: 16px">
            <x-marketplace::icon name="check" class="b-icon" />

            <div>@lang('marketplace::app.vendor.onboarding.approved')</div>
        </div>
    @endif

    <div class="card card-pad" style="margin-bottom: 16px">
        <div class="row-between">
            <div>
                <div class="caps muted">@lang('marketplace::app.vendor.onboarding.progress')</div>

                <div class="bold" style="font-size: 22px; color: var(--heading)">{{ $progress }}%</div>
            </div>

            @if ($vendor->status->canSubmit())
                <form method="POST" action="{{ route('vendor.onboarding.submit') }}">
                    @csrf

                    <button type="submit" class="btn btn-primary" @disabled(! $canSubmit)>
                        @lang('marketplace::app.vendor.onboarding.submit')
                    </button>
                </form>
            @endif
        </div>

        <div class="progress" style="margin-top: 12px"><span style="width: {{ $progress }}%"></span></div>

        @if ($vendor->status->canSubmit() && ! $canSubmit)
            <p class="xs muted" style="margin-top: 8px">@lang('marketplace::app.vendor.onboarding.submit-hint')</p>
        @endif
    </div>

    <div class="checklist">
        @foreach ($steps as $index => $step)
            <div class="check-row {{ $step['status']->value }}">
                <div class="num">
                    @if ($step['status']->value === 'done')
                        <x-marketplace::icon name="check" :size="15" />
                    @elseif ($step['status']->value === 'locked')
                        <x-marketplace::icon name="lock" :size="14" />
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>

                <div class="grow">
                    <div class="title">
                        @lang('marketplace::app.vendor.onboarding.steps.'.$step['key'].'.title')

                        @unless ($step['required'])
                            <span class="xs muted">· @lang('marketplace::app.vendor.onboarding.optional')</span>
                        @endunless
                    </div>

                    <div class="desc">@lang('marketplace::app.vendor.onboarding.steps.'.$step['key'].'.description')</div>
                </div>

                <x-marketplace::pill :tone="$step['status']->tone()">
                    @lang('marketplace::app.step-statuses.'.$step['status']->value)
                </x-marketplace::pill>

                @if ($step['route'])
                    <a href="{{ route($step['route']) }}" class="btn btn-secondary btn-sm">
                        @lang($step['status']->value === 'done' ? 'marketplace::app.vendor.onboarding.edit' : 'marketplace::app.vendor.onboarding.start')
                    </a>
                @endif
            </div>
        @endforeach
    </div>
@endsection
