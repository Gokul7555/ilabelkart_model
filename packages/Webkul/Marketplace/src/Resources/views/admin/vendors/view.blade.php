@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $vendor->company_name)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.vendors.index') }}">@lang('marketplace::app.admin.vendors.index.title')</a>
        /
        <span aria-current="page">{{ $vendor->company_name }}</span>
    </nav>

    <x-marketplace::page-header icon="building" :title="$vendor->company_name" :subtitle="$vendor->legal_name">
        <x-slot:actions>
            <x-marketplace::pill :tone="$vendor->status->tone()" class="strong">@lang('marketplace::app.vendor-statuses.'.$vendor->status->value)</x-marketplace::pill>
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <div class="stack-16">
            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.company')</h3></div>

                <dl class="kv card-body">
                    <dt>@lang('marketplace::app.vendor.company.business-type')</dt>
                    <dd>{{ $vendor->business_type ? trans('marketplace::app.business-types.'.$vendor->business_type) : '—' }}</dd>

                    <dt>@lang('marketplace::app.vendor.company.gstin')</dt>
                    <dd class="mono">{{ $vendor->gstin ?: '—' }}</dd>

                    <dt>@lang('marketplace::app.vendor.company.pan')</dt>
                    <dd class="mono">{{ $vendor->pan ?: '—' }}</dd>

                    <dt>@lang('marketplace::app.admin.vendors.view.contact')</dt>
                    <dd>{{ $vendor->owner?->name }} · {{ $vendor->email }} · {{ $vendor->phone }}</dd>

                    <dt>@lang('marketplace::app.admin.vendors.view.address')</dt>
                    <dd>{{ collect([$vendor->address_line1, $vendor->address_line2, $vendor->city, $vendor->state, $vendor->pincode])->filter()->implode(', ') ?: '—' }}</dd>

                    <dt>@lang('marketplace::app.vendor.company.website')</dt>
                    <dd>{{ $vendor->website ?: '—' }}</dd>

                    <dt>@lang('marketplace::app.vendor.company.about')</dt>
                    <dd>{{ $vendor->about ?: '—' }}</dd>
                </dl>
            </section>

            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.vendor.kyc.documents')</h3></div>

                @foreach (\Webkul\Marketplace\Enums\DocumentType::cases() as $type)
                    @php($document = $vendor->documents->firstWhere('type', $type))

                    <div class="doc-row">
                        <div class="doc-main">
                            <div class="bold">
                                @lang('marketplace::app.document-types.'.$type->value)

                                @unless ($type->isRequired())
                                    <span class="xs muted">· @lang('marketplace::app.vendor.onboarding.optional')</span>
                                @endunless
                            </div>

                            @if ($document)
                                <div class="xs muted">
                                    <a href="{{ route('admin.marketplace.vendors.files.download', [$vendor->id, 'document', $document->id]) }}">{{ $document->original_name }}</a>

                                    @if ($document->number) · <span class="mono">{{ $document->number }}</span> @endif
                                </div>

                                @if ($document->rejection_reason)
                                    <div class="err">{{ $document->rejection_reason }}</div>
                                @endif
                            @else
                                <div class="xs muted">@lang('marketplace::app.vendor.kyc.not-uploaded')</div>
                            @endif
                        </div>

                        @if ($document)
                            <x-marketplace::pill :tone="$document->status->tone()">@lang('marketplace::app.review-statuses.'.$document->status->value)</x-marketplace::pill>

                            @include('marketplace::admin.partials.review-actions', [
                                'record' => $document,
                                'action' => route('admin.marketplace.vendors.documents.review', [$vendor->id, $document->id]),
                            ])
                        @endif
                    </div>
                @endforeach
            </section>

            <section class="card">
                <div class="card-head">
                    <h3>@lang('marketplace::app.vendor.kyc.bank')</h3>

                    @if ($vendor->bankAccount)
                        <x-marketplace::pill :tone="$vendor->bankAccount->status->tone()">@lang('marketplace::app.review-statuses.'.$vendor->bankAccount->status->value)</x-marketplace::pill>
                    @endif
                </div>

                @if ($account = $vendor->bankAccount)
                    <dl class="kv card-body">
                        <dt>@lang('marketplace::app.vendor.kyc.account-holder')</dt>
                        <dd>{{ $account->account_holder }}</dd>

                        <dt>@lang('marketplace::app.vendor.kyc.account-number')</dt>
                        <dd class="mono">{{ $account->account_number }}</dd>

                        <dt>@lang('marketplace::app.vendor.kyc.ifsc')</dt>
                        <dd class="mono">{{ $account->ifsc }}</dd>

                        <dt>@lang('marketplace::app.vendor.kyc.bank-name')</dt>
                        <dd>{{ $account->bank_name }}{{ $account->branch ? ', '.$account->branch : '' }}</dd>

                        @if ($account->rejection_reason)
                            <dt>@lang('marketplace::app.admin.vendors.view.reason')</dt>
                            <dd class="err">{{ $account->rejection_reason }}</dd>
                        @endif
                    </dl>

                    <div class="card-foot" style="justify-content: space-between">
                        <span class="xs muted">@lang('marketplace::app.admin.vendors.view.penny-drop')</span>

                        @include('marketplace::admin.partials.review-actions', [
                            'record' => $account,
                            'action' => route('admin.marketplace.vendors.bank.review', $vendor->id),
                        ])
                    </div>
                @else
                    <div class="empty small">@lang('marketplace::app.admin.vendors.view.no-bank')</div>
                @endif
            </section>

            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.vendor.kyc.certificates')</h3></div>

                @forelse ($vendor->certificates as $certificate)
                    <div class="doc-row">
                        <div class="doc-main">
                            <div class="bold">@lang('marketplace::app.certificate-types.'.$certificate->type->value) · <span class="mono">{{ $certificate->number }}</span></div>

                            <div class="xs muted">
                                <a href="{{ route('admin.marketplace.vendors.files.download', [$vendor->id, 'certificate', $certificate->id]) }}">{{ $certificate->original_name }}</a>
                                · {{ $certificate->issued_on->toFormattedDateString() }} → {{ $certificate->expires_on->toFormattedDateString() }}
                            </div>
                        </div>

                        <x-marketplace::pill :tone="$certificate->status->tone()">@lang('marketplace::app.review-statuses.'.$certificate->status->value)</x-marketplace::pill>

                        @include('marketplace::admin.partials.review-actions', [
                            'record' => $certificate,
                            'action' => route('admin.marketplace.vendors.certificates.review', [$vendor->id, $certificate->id]),
                        ])
                    </div>
                @empty
                    <div class="empty small">@lang('marketplace::app.vendor.kyc.no-certificates')</div>
                @endforelse
            </section>

            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.vendor.capabilities.title')</h3></div>

                @if ($capability = $vendor->capability)
                    <dl class="kv card-body">
                        <dt>@lang('marketplace::app.vendor.capabilities.print-methods')</dt>
                        <dd>{{ collect($capability->print_methods)->map(fn ($m) => trans('marketplace::app.print-methods.'.$m))->implode(', ') }}</dd>

                        <dt>@lang('marketplace::app.vendor.capabilities.materials')</dt>
                        <dd>{{ collect($capability->materials)->map(fn ($m) => trans('marketplace::app.materials.'.$m))->implode(', ') }}</dd>

                        <dt>@lang('marketplace::app.vendor.capabilities.max-colors')</dt>
                        <dd>{{ $capability->max_colors ?? '—' }}</dd>

                        <dt>@lang('marketplace::app.admin.vendors.view.size-range')</dt>
                        <dd>{{ $capability->min_size_mm ?? '—' }} – {{ $capability->max_size_mm ?? '—' }} mm</dd>

                        <dt>@lang('marketplace::app.vendor.capabilities.monthly-capacity')</dt>
                        <dd class="mono">{{ number_format($capability->monthly_capacity) }}</dd>

                        <dt>@lang('marketplace::app.vendor.capabilities.lead-time')</dt>
                        <dd>{{ $capability->lead_time_days }}</dd>

                        <dt>@lang('marketplace::app.vendor.capabilities.machines')</dt>
                        <dd>{{ implode(', ', $capability->machines ?? []) ?: '—' }}</dd>
                    </dl>
                @else
                    <div class="empty small">@lang('marketplace::app.admin.vendors.view.no-capabilities')</div>
                @endif
            </section>
        </div>

        <div class="stack-16">
            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.checklist')</h3></div>

                <div class="card-body stack-12">
                    @foreach ($steps as $step)
                        <div class="row-between small">
                            <span>@lang('marketplace::app.vendor.onboarding.steps.'.$step['key'].'.title')</span>

                            <x-marketplace::pill :tone="$step['status']->tone()">@lang('marketplace::app.step-statuses.'.$step['status']->value)</x-marketplace::pill>
                        </div>
                    @endforeach
                </div>
            </section>

            @if (bouncer()->hasPermission('marketplace.commission'))
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.admin.commission.vendor-rate')</h3></div>

                    <form method="POST" action="{{ route('admin.marketplace.commission.vendors.update', $vendor->id) }}" class="card-body row" novalidate>
                        @csrf
                        @method('PUT')

                        <input name="commission_rate" type="number" step="0.01" min="0" max="100" class="input mono grow" value="{{ $vendor->commission_rate }}" placeholder="{{ trans('marketplace::app.admin.commission.use-default') }}" aria-label="{{ trans('marketplace::app.admin.commission.vendor-rate') }}">

                        <button type="submit" class="btn btn-secondary btn-sm">@lang('marketplace::app.common.save')</button>
                    </form>
                </section>
            @endif

            @if (bouncer()->hasPermission('marketplace.vendors.decide'))
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.decision')</h3></div>

                    <form method="POST" action="{{ route('admin.marketplace.vendors.decide', $vendor->id) }}" class="card-body stack-16">
                        @csrf

                        @unless ($readyForApproval)
                            <div class="banner warning">
                                <x-marketplace::icon name="alert" class="b-icon" />

                                <div>@lang('marketplace::app.admin.vendors.view.not-ready')</div>
                            </div>
                        @endunless

                        @if ($vendor->review_note)
                            <div class="xs muted">
                                @lang('marketplace::app.admin.vendors.view.last-note', ['date' => $vendor->reviewed_at?->toDayDateTimeString(), 'name' => $vendor->reviewer?->name])

                                <div style="color: var(--text)">{{ $vendor->review_note }}</div>
                            </div>
                        @endif

                        <x-marketplace::field name="note" :label="trans('marketplace::app.admin.vendors.view.note')" :hint="trans('marketplace::app.admin.vendors.view.note-hint')">
                            <textarea id="note" name="note" class="textarea" rows="4">{{ old('note') }}</textarea>
                        </x-marketplace::field>

                        <div class="col">
                            <button type="submit" name="decision" value="approve" class="btn btn-success" @disabled(! $readyForApproval)>
                                <x-marketplace::icon name="check" :size="15" /> @lang('marketplace::app.admin.vendors.view.approve')
                            </button>

                            <button type="submit" name="decision" value="request-changes" class="btn btn-warning">
                                @lang('marketplace::app.admin.vendors.view.request-changes')
                            </button>

                            <button type="submit" name="decision" value="reject" class="btn btn-outline-danger">
                                @lang('marketplace::app.admin.vendors.view.reject-application')
                            </button>
                        </div>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
