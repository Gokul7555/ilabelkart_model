@extends('marketplace::layouts.panel', ['panel' => 'admin'])

@section('title', $product->name)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('admin.marketplace.products.index') }}">@lang('marketplace::app.admin.products.index.title')</a>
        /
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <x-marketplace::page-header icon="catalog" :title="$product->name" :subtitle="$product->vendor->company_name">
        <x-slot:actions>
            <x-marketplace::product-status :product="$product" />
        </x-slot>
    </x-marketplace::page-header>

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.product-spec')
        </div>

        <div class="stack-16">
            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.index.vendor')</h3></div>

                <div class="card-body stack-12">
                    <a href="{{ route('admin.marketplace.vendors.view', $product->vendor_id) }}" class="bold">{{ $product->vendor->company_name }}</a>

                    <x-marketplace::pill :tone="$product->vendor->status->tone()">@lang('marketplace::app.vendor-statuses.'.$product->vendor->status->value)</x-marketplace::pill>

                    <div class="small muted">@lang('marketplace::app.vendor.catalog.stock'): <span class="mono">{{ number_format($product->stock) }}</span></div>
                </div>
            </section>

            @if ($product->required_certificate && ! $certificateSatisfied)
                <div class="banner warning">
                    <x-marketplace::icon name="alert" class="b-icon" />

                    <div>@lang('marketplace::app.admin.products.view.certificate-missing', ['type' => trans('marketplace::app.certificate-types.'.$product->required_certificate->value)])</div>
                </div>
            @endif

            @if ($product->status->value === 'pending' && bouncer()->hasPermission('marketplace.products.decide'))
                <section class="card">
                    <div class="card-head"><h3>@lang('marketplace::app.admin.vendors.view.decision')</h3></div>

                    <form method="POST" action="{{ route('admin.marketplace.products.decide', $product->id) }}" class="card-body stack-16">
                        @csrf

                        @if ($product->isPublished())
                            <div class="banner info">
                                <x-marketplace::icon name="info" class="b-icon" />

                                <div>@lang('marketplace::app.admin.products.view.update-of-live')</div>
                            </div>
                        @endif

                        <x-marketplace::field name="note" :label="trans('marketplace::app.admin.vendors.view.note')" :hint="trans('marketplace::app.admin.products.view.note-hint')">
                            <textarea id="note" name="note" class="textarea" rows="4" placeholder="{{ trans('marketplace::app.admin.products.view.note-placeholder') }}">{{ old('note') }}</textarea>
                        </x-marketplace::field>

                        <div class="col">
                            <button type="submit" name="decision" value="approve" class="btn btn-success">
                                <x-marketplace::icon name="check" :size="15" /> @lang('marketplace::app.admin.products.view.approve')
                            </button>

                            <button type="submit" name="decision" value="revision" class="btn btn-warning">@lang('marketplace::app.admin.products.view.revision')</button>

                            <button type="submit" name="decision" value="reject" class="btn btn-outline-danger">@lang('marketplace::app.admin.products.view.reject')</button>
                        </div>
                    </form>
                </section>
            @elseif ($product->review_note)
                <section class="card card-pad stack-12">
                    <div class="caps muted">@lang('marketplace::app.admin.vendors.view.last-note', ['date' => $product->reviewed_at?->toDayDateTimeString(), 'name' => $product->reviewer?->name])</div>

                    <div>{{ $product->review_note }}</div>
                </section>
            @endif

            @if ($product->product_id)
                <a href="{{ route('admin.catalog.products.edit', $product->product_id) }}" class="btn btn-secondary btn-block">@lang('marketplace::app.admin.products.view.open-storefront-product')</a>
            @endif
        </div>
    </div>
@endsection
