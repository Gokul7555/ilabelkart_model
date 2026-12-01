@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', trans('marketplace::app.vendor.kyc.title'))

@section('content')
    <x-marketplace::page-header
        icon="shield"
        :title="trans('marketplace::app.vendor.kyc.title')"
        :subtitle="trans('marketplace::app.vendor.kyc.subtitle')"
    />

    <div class="stack-20">
        <section class="card" id="documents">
            <div class="card-head">
                <h3>@lang('marketplace::app.vendor.kyc.documents')</h3>

                <span class="sub">@lang('marketplace::app.vendor.kyc.documents-hint')</span>
            </div>

            @foreach (\Webkul\Marketplace\Enums\DocumentType::cases() as $type)
                @php($document = $documents[$type->value] ?? null)

                <div class="doc-row">
                    <div class="icon-chip"><x-marketplace::icon name="file" /></div>

                    <div class="doc-main">
                        <div class="bold">
                            @lang('marketplace::app.document-types.'.$type->value)

                            @unless ($type->isRequired())
                                <span class="xs muted">· @lang('marketplace::app.vendor.onboarding.optional')</span>
                            @endunless
                        </div>

                        @if ($document)
                            <div class="xs muted">
                                <a href="{{ route('vendor.kyc.files.download', ['document', $document->id]) }}">{{ $document->original_name }}</a>

                                @if ($document->number) · <span class="mono">{{ $document->number }}</span> @endif
                            </div>

                            @if ($document->status->value === 'rejected')
                                <div class="err">@lang('marketplace::app.vendor.kyc.rejected-reason', ['reason' => $document->rejection_reason])</div>
                            @endif
                        @else
                            <div class="xs muted">@lang('marketplace::app.vendor.kyc.not-uploaded')</div>
                        @endif
                    </div>

                    @if ($document)
                        <x-marketplace::pill :tone="$document->status->tone()">@lang('marketplace::app.review-statuses.'.$document->status->value)</x-marketplace::pill>
                    @endif

                    <form method="POST" action="{{ route('vendor.kyc.documents.store', $type->value) }}" enctype="multipart/form-data" class="inline">
                        @csrf

                        <input name="number" class="input mono" style="height: 32px; width: 170px; font-size: 13px" value="{{ $document?->number }}" placeholder="{{ trans('marketplace::app.vendor.kyc.number') }}" aria-label="{{ trans('marketplace::app.vendor.kyc.number') }}">

                        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required aria-label="{{ trans('marketplace::app.vendor.kyc.file') }}">

                        <button type="submit" class="btn btn-secondary btn-sm">
                            <x-marketplace::icon name="upload" :size="14" />

                            @lang($document ? 'marketplace::app.vendor.kyc.re-upload' : 'marketplace::app.vendor.kyc.upload')
                        </button>
                    </form>
                </div>
            @endforeach
        </section>

        <section class="card" id="bank">
            <div class="card-head">
                <h3>@lang('marketplace::app.vendor.kyc.bank')</h3>

                @if ($vendor->bankAccount)
                    <x-marketplace::pill :tone="$vendor->bankAccount->status->tone()">@lang('marketplace::app.review-statuses.'.$vendor->bankAccount->status->value)</x-marketplace::pill>
                @endif

                <span class="sub" style="margin-left: auto">@lang('marketplace::app.vendor.kyc.bank-hint')</span>
            </div>

            @if ($vendor->bankAccount?->status?->value === 'rejected')
                <div class="banner danger" style="margin: 16px 22px 0">
                    <x-marketplace::icon name="alert" class="b-icon" />

                    <div>@lang('marketplace::app.vendor.kyc.rejected-reason', ['reason' => $vendor->bankAccount->rejection_reason])</div>
                </div>
            @endif

            <form method="POST" action="{{ route('vendor.kyc.bank.update') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="card-body form-grid">
                    <x-marketplace::field name="account_holder" :label="trans('marketplace::app.vendor.kyc.account-holder')" class="span-2">
                        <input id="account_holder" name="account_holder" class="input" value="{{ old('account_holder', $vendor->bankAccount?->account_holder) }}" required>
                    </x-marketplace::field>

                    <x-marketplace::field name="account_number" :label="trans('marketplace::app.vendor.kyc.account-number')" :hint="$vendor->bankAccount ? trans('marketplace::app.vendor.kyc.on-file', ['number' => $vendor->bankAccount->maskedNumber()]) : null">
                        <input id="account_number" name="account_number" class="input mono" inputmode="numeric" autocomplete="off" required>
                    </x-marketplace::field>

                    <x-marketplace::field name="account_number_confirmation" :label="trans('marketplace::app.vendor.kyc.confirm-account-number')">
                        <input id="account_number_confirmation" name="account_number_confirmation" class="input mono" inputmode="numeric" autocomplete="off" required>
                    </x-marketplace::field>

                    <x-marketplace::field name="ifsc" :label="trans('marketplace::app.vendor.kyc.ifsc')">
                        <input id="ifsc" name="ifsc" class="input mono" value="{{ old('ifsc', $vendor->bankAccount?->ifsc) }}" maxlength="11" style="text-transform: uppercase" required>
                    </x-marketplace::field>

                    <x-marketplace::field name="bank_name" :label="trans('marketplace::app.vendor.kyc.bank-name')">
                        <input id="bank_name" name="bank_name" class="input" value="{{ old('bank_name', $vendor->bankAccount?->bank_name) }}" required>
                    </x-marketplace::field>

                    <x-marketplace::field name="branch" :label="trans('marketplace::app.vendor.kyc.branch')" class="span-2">
                        <input id="branch" name="branch" class="input" value="{{ old('branch', $vendor->bankAccount?->branch) }}">
                    </x-marketplace::field>
                </div>

                <div class="card-foot">
                    @if ($vendor->bankAccount?->status?->value === 'verified')
                        <span class="xs muted grow">@lang('marketplace::app.vendor.kyc.bank-change-warning')</span>
                    @endif

                    <button type="submit" class="btn btn-primary">@lang('marketplace::app.vendor.kyc.save-bank')</button>
                </div>
            </form>
        </section>

        <section class="card" id="certificates">
            <div class="card-head">
                <h3>@lang('marketplace::app.vendor.kyc.certificates')</h3>

                <span class="sub">@lang('marketplace::app.vendor.kyc.certificates-hint')</span>
            </div>

            @forelse ($vendor->certificates as $certificate)
                <div class="doc-row">
                    <div class="icon-chip"><x-marketplace::icon name="award" /></div>

                    <div class="doc-main">
                        <div class="bold">@lang('marketplace::app.certificate-types.'.$certificate->type->value) · <span class="mono">{{ $certificate->number }}</span></div>

                        <div class="xs muted">
                            <a href="{{ route('vendor.kyc.files.download', ['certificate', $certificate->id]) }}">{{ $certificate->original_name }}</a>
                            · @lang('marketplace::app.vendor.kyc.valid-until', ['date' => $certificate->expires_on->toFormattedDateString()])
                        </div>

                        @if ($certificate->status->value === 'rejected')
                            <div class="err">@lang('marketplace::app.vendor.kyc.rejected-reason', ['reason' => $certificate->rejection_reason])</div>
                        @elseif ($certificate->expiresWithin(config('marketplace.certificate_expiry_warning_days')))
                            <div class="err" style="color: var(--warning-ink)">@lang('marketplace::app.vendor.kyc.expires-in', ['days' => $certificate->daysLeft()])</div>
                        @endif
                    </div>

                    <x-marketplace::pill :tone="$certificate->status->tone()">@lang('marketplace::app.review-statuses.'.$certificate->status->value)</x-marketplace::pill>

                    <details class="reveal" style="width: 100%">
                        <summary class="btn btn-secondary btn-sm">@lang('marketplace::app.vendor.kyc.renew')</summary>

                        @include('marketplace::vendor.partials.certificate-form', ['certificate' => $certificate])
                    </details>
                </div>
            @empty
                <div class="empty">
                    <div class="e-icon"><x-marketplace::icon name="award" :size="22" /></div>

                    <h4>@lang('marketplace::app.vendor.kyc.no-certificates')</h4>
                </div>
            @endforelse

            <div class="card-body" style="border-top: 1px solid var(--border)">
                <details class="reveal" @if ($errors->hasAny(['type', 'issued_on', 'expires_on'])) open @endif>
                    <summary class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.kyc.add-certificate')</summary>

                    @include('marketplace::vendor.partials.certificate-form', ['certificate' => null])
                </details>
            </div>
        </section>
    </div>
@endsection
