@extends('marketplace::layouts.base')

@php
    if ($panel === 'buyer') {
        $user = auth()->guard('customer')->user();

        $displayName = trim($user->first_name.' '.$user->last_name);

        $portal = trans('marketplace::app.rfq.portal');

        $meta = $user->email;

        $logoutRoute = route('shop.customer.session.destroy');

        $logoutMethod = 'DELETE';

        $nav = [
            ['label' => trans('marketplace::app.rfq.nav.new'), 'icon' => 'plus', 'url' => route('marketplace.rfqs.create'), 'active' => request()->routeIs('marketplace.rfqs.create')],
            ['label' => trans('marketplace::app.rfq.nav.requests'), 'icon' => 'receipt', 'url' => route('marketplace.rfqs.index'), 'active' => request()->routeIs('marketplace.rfqs.index', 'marketplace.rfqs.show')],
            ['label' => trans('marketplace::app.rfq.nav.orders'), 'icon' => 'orders', 'url' => route('shop.customers.account.orders.index'), 'active' => false],
            ['label' => trans('marketplace::app.rfq.nav.store'), 'icon' => 'arrow-left', 'url' => route('shop.home.index'), 'active' => false],
        ];
    } elseif ($panel === 'admin') {
        $user = auth()->guard('admin')->user();

        $portal = trans('marketplace::app.admin.portal');

        $meta = $user->email;

        $logoutRoute = route('admin.session.destroy');

        $logoutMethod = 'DELETE';

        $nav = [
            ['label' => trans('marketplace::app.admin.nav.queue'), 'icon' => 'inbox', 'url' => route('admin.marketplace.vendors.index'), 'active' => request()->routeIs('admin.marketplace.vendors.index') && request('status', 'under_review') === 'under_review'],
            ['label' => trans('marketplace::app.admin.nav.all'), 'icon' => 'users', 'url' => route('admin.marketplace.vendors.index', ['status' => 'all']), 'active' => request()->routeIs('admin.marketplace.vendors.*') && (request('status') === 'all' || request()->routeIs('admin.marketplace.vendors.view'))],
            ['label' => trans('marketplace::app.admin.nav.products'), 'icon' => 'catalog', 'url' => route('admin.marketplace.products.index'), 'active' => request()->routeIs('admin.marketplace.products.*')],
            ['label' => trans('marketplace::app.admin.nav.orders'), 'icon' => 'orders', 'url' => route('admin.marketplace.orders.index'), 'active' => request()->routeIs('admin.marketplace.orders.*')],
            ['label' => trans('marketplace::app.admin.nav.complaints'), 'icon' => 'alert', 'url' => route('admin.marketplace.complaints.index'), 'active' => request()->routeIs('admin.marketplace.complaints.*'), 'badge' => app(\Webkul\Marketplace\Repositories\ComplaintRepository::class)->statusCounts()['disputed'] ?? 0],
            ['label' => trans('marketplace::app.admin.nav.rfqs'), 'icon' => 'receipt', 'url' => route('admin.marketplace.rfqs.index'), 'active' => request()->routeIs('admin.marketplace.rfqs.*')],
            ['label' => trans('marketplace::app.admin.nav.payouts'), 'icon' => 'wallet', 'url' => route('admin.marketplace.payouts.index'), 'active' => request()->routeIs('admin.marketplace.payouts.*')],
            ['label' => trans('marketplace::app.admin.nav.commission'), 'icon' => 'receipt', 'url' => route('admin.marketplace.commission.index'), 'active' => request()->routeIs('admin.marketplace.commission.*')],
            ['label' => trans('marketplace::app.admin.nav.back'), 'icon' => 'arrow-left', 'url' => route('admin.dashboard.index'), 'active' => false],
        ];
    } else {
        $user = auth()->guard('vendor')->user();

        $vendor = $user->vendor;

        $portal = trans('marketplace::app.vendor.portal');

        $meta = $vendor->company_name;

        $logoutRoute = route('vendor.session.destroy');

        $logoutMethod = 'POST';

        $nav = [
            ['label' => trans('marketplace::app.vendor.nav.dashboard'), 'icon' => 'dashboard', 'url' => route('vendor.dashboard.index'), 'active' => request()->routeIs('vendor.dashboard.*')],
            ['label' => trans('marketplace::app.vendor.nav.onboarding'), 'icon' => 'checklist', 'url' => route('vendor.onboarding.index'), 'active' => request()->routeIs('vendor.onboarding.*', 'vendor.company.*')],
            ['label' => trans('marketplace::app.vendor.nav.kyc'), 'icon' => 'shield', 'url' => route('vendor.kyc.index'), 'active' => request()->routeIs('vendor.kyc.*')],
            ['label' => trans('marketplace::app.vendor.nav.capabilities'), 'icon' => 'factory', 'url' => route('vendor.capabilities.edit'), 'active' => request()->routeIs('vendor.capabilities.*')],
            ['label' => trans('marketplace::app.vendor.nav.catalog'), 'icon' => 'catalog', 'url' => route('vendor.catalog.index'), 'active' => request()->routeIs('vendor.catalog.*'), 'locked' => ! $vendor->status->canSell()],
            ['label' => trans('marketplace::app.vendor.nav.orders'), 'icon' => 'orders', 'url' => route('vendor.orders.index'), 'active' => request()->routeIs('vendor.orders.*'), 'locked' => ! $vendor->status->canSell(), 'badge' => app(\Webkul\Marketplace\Repositories\SubOrderRepository::class)->statusCounts($vendor->id)['awaiting'] ?? 0],
            ['label' => trans('marketplace::app.vendor.nav.complaints'), 'icon' => 'alert', 'url' => route('vendor.complaints.index'), 'active' => request()->routeIs('vendor.complaints.*'), 'locked' => ! $vendor->status->canSell(), 'badge' => app(\Webkul\Marketplace\Repositories\ComplaintRepository::class)->statusCounts($vendor->id)['raised'] ?? 0],
            ['label' => trans('marketplace::app.vendor.nav.rfqs'), 'icon' => 'receipt', 'url' => route('vendor.rfqs.index'), 'active' => request()->routeIs('vendor.rfqs.*'), 'locked' => ! $vendor->status->canSell(), 'badge' => $vendor->status->canSell() ? app(\Webkul\Marketplace\Repositories\RfqInviteRepository::class)->countToAnswer($vendor->id) : 0],
            ['label' => trans('marketplace::app.vendor.nav.settlements'), 'icon' => 'wallet', 'url' => route('vendor.settlements.index'), 'active' => request()->routeIs('vendor.settlements.*'), 'locked' => ! $vendor->status->canSell()],
        ];
    }
@endphp

@php($displayName ??= $user->name)

@section('body')
    <header class="topbar">
        <button type="button" class="icon-btn menu-toggle" data-sidebar-toggle aria-label="{{ trans('marketplace::app.layout.menu') }}">
            <x-marketplace::icon name="menu" :size="18" />
        </button>

        <x-marketplace::logo />

        <span class="divider"></span>

        <span class="caps" style="color: var(--logo-accent)">{{ $portal }}</span>

        <span class="spacer"></span>

        <button type="button" class="icon-btn theme-btn" data-theme-toggle aria-label="{{ trans('marketplace::app.layout.theme') }}">
            <x-marketplace::icon name="moon" :size="17" />
        </button>

        <div class="topbar-user">
            <span class="long">{{ $displayName }}</span>
        </div>

        <form method="POST" action="{{ $logoutRoute }}">
            @csrf
            @method($logoutMethod)

            <button type="submit" class="icon-btn theme-btn" aria-label="{{ trans('marketplace::app.layout.sign-out') }}" title="{{ trans('marketplace::app.layout.sign-out') }}">
                <x-marketplace::icon name="logout" :size="17" />
            </button>
        </form>
    </header>

    <div class="shell">
        <aside class="sidebar">
            <div class="sb-user">
                <div class="icon-chip" style="background: var(--header-hover); color: var(--logo-accent)">
                    <x-marketplace::icon name="{{ ['admin' => 'shield', 'buyer' => 'user'][$panel] ?? 'building' }}" />
                </div>

                <div style="min-width: 0">
                    <div class="name">{{ $displayName }}</div>

                    <div class="meta">{{ $meta }}</div>
                </div>
            </div>

            <div class="sb-section">@lang('marketplace::app.layout.menu')</div>

            <nav class="sb-nav">
                @foreach ($nav as $item)
                    @if ($item['locked'] ?? false)
                        <span class="sb-link locked" title="{{ trans('marketplace::app.vendor.nav.locked') }}">
                            <x-marketplace::icon :name="$item['icon']" />

                            {{ $item['label'] }}

                            <span class="badge"><x-marketplace::icon name="lock" :size="11" /></span>
                        </span>
                    @else
                        <a href="{{ $item['url'] }}" @class(['sb-link', 'active' => $item['active']]) @if ($item['active']) aria-current="page" @endif>
                            <x-marketplace::icon :name="$item['icon']" />

                            {{ $item['label'] }}

                            @if ($item['badge'] ?? 0)
                                <span class="badge">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="sb-foot">© {{ date('Y') }} ilabelkart</div>
        </aside>

        <div class="scrim" data-sidebar-toggle></div>

        <main class="content">
            <div class="container wide">
                <x-marketplace::flash />

                @yield('content')
            </div>
        </main>
    </div>
@endsection
