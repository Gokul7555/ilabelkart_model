@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', trans('marketplace::app.admin.vendors.index.title'))

@section('content')
    <x-marketplace::page-header
        icon="users"
        :title="trans('marketplace::app.admin.vendors.index.title')"
        :subtitle="trans('marketplace::app.admin.vendors.index.subtitle')"
    >
        <x-slot:actions>
            <form method="GET" class="input-icon">
                <input type="hidden" name="status" value="{{ $status ?? 'all' }}">

                <x-marketplace::icon name="search" :size="15" />

                <input name="search" class="input" style="width: 260px" value="{{ request('search') }}" placeholder="{{ trans('marketplace::app.admin.vendors.index.search') }}" aria-label="{{ trans('marketplace::app.admin.vendors.index.search') }}">
            </form>
        </x-slot>
    </x-marketplace::page-header>

    <div class="fchips" style="margin-bottom: 14px">
        <a href="{{ route('admin.marketplace.vendors.index', ['status' => 'all']) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">
            @lang('marketplace::app.admin.vendors.index.all')

            <span class="n">{{ array_sum($counts) }}</span>
        </a>

        @foreach (\Webkul\Marketplace\Enums\VendorStatus::cases() as $case)
            <a href="{{ route('admin.marketplace.vendors.index', ['status' => $case->value]) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">
                @lang('marketplace::app.vendor-statuses.'.$case->value)

                <span class="n">{{ $counts[$case->value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="card">
        @if ($vendors->isEmpty())
            <div class="empty">
                <div class="e-icon"><x-marketplace::icon name="inbox" :size="22" /></div>

                <h4>@lang('marketplace::app.admin.vendors.index.empty')</h4>
            </div>
        @else
            <div class="table-wrap">
                <table class="tbl">
                    <thead>
                        <tr>
                            <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.owner')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.submitted')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.onboarding')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.kyc')</th>
                            <th>@lang('marketplace::app.admin.vendors.index.status')</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($vendors as $vendor)
                            @php
                                $verifiedDocs = $vendor->documents->where('status', \Webkul\Marketplace\Enums\ReviewStatus::VERIFIED)->count();
                                $pendingDocs = $vendor->documents->where('status', \Webkul\Marketplace\Enums\ReviewStatus::PENDING)->count();
                                $progress = $onboardingService->progress($vendor);
                            @endphp

                            <tr>
                                <td>
                                    <div class="t-name">{{ $vendor->company_name }}</div>

                                    <div class="t-sub mono">{{ $vendor->gstin ?: '—' }}</div>
                                </td>

                                <td>
                                    <div>{{ $vendor->owner?->name }}</div>

                                    <div class="t-sub">{{ $vendor->email }}</div>
                                </td>

                                <td class="small">{{ $vendor->submitted_at?->diffForHumans() ?? '—' }}</td>

                                <td style="min-width: 120px">
                                    <div class="xs mono">{{ $progress }}%</div>

                                    <div class="progress" style="height: 6px"><span style="width: {{ $progress }}%"></span></div>
                                </td>

                                <td class="small">
                                    @lang('marketplace::app.admin.vendors.index.kyc-summary', ['verified' => $verifiedDocs, 'pending' => $pendingDocs])
                                </td>

                                <td>
                                    <x-marketplace::pill :tone="$vendor->status->tone()">@lang('marketplace::app.vendor-statuses.'.$vendor->status->value)</x-marketplace::pill>
                                </td>

                                <td class="right">
                                    <a href="{{ route('admin.marketplace.vendors.view', $vendor->id) }}" class="btn btn-secondary btn-xs">@lang('marketplace::app.admin.vendors.index.review')</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($vendors->hasPages())
                <div class="pager">
                    <span class="xs muted grow">@lang('marketplace::app.admin.vendors.index.showing', ['from' => $vendors->firstItem(), 'to' => $vendors->lastItem(), 'total' => $vendors->total()])</span>

                    @if ($vendors->previousPageUrl())
                        <a href="{{ $vendors->previousPageUrl() }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.common.previous')</a>
                    @endif

                    @if ($vendors->nextPageUrl())
                        <a href="{{ $vendors->nextPageUrl() }}" class="btn btn-secondary btn-sm">@lang('marketplace::app.common.next')</a>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
