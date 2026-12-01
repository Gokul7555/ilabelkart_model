@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@section('title', $product->name)

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.catalog.index') }}">@lang('marketplace::app.vendor.catalog.title')</a>
        /
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <x-marketplace::page-header icon="catalog" :title="$product->name" :subtitle="$product->size">
        <x-slot:actions>
            <x-marketplace::product-status :product="$product" />

            @if ($product->status->isEditable())
                <a href="{{ route('vendor.catalog.edit', $product->id) }}" class="btn btn-secondary btn-sm">
                    <x-marketplace::icon name="edit" :size="14" /> @lang('marketplace::app.vendor.catalog.edit-spec')
                </a>
            @endif

            @if ($product->status->value === 'live')
                <form method="POST" action="{{ route('vendor.catalog.pause', $product->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-secondary btn-sm">@lang('marketplace::app.vendor.catalog.pause')</button>
                </form>
            @elseif ($product->status->value === 'paused')
                <form method="POST" action="{{ route('vendor.catalog.resume', $product->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.catalog.resume')</button>
                </form>
            @endif

            @unless ($product->isPublished())
                <form method="POST" action="{{ route('vendor.catalog.destroy', $product->id) }}" data-confirm="{{ trans('marketplace::app.vendor.catalog.delete-confirm') }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger btn-sm">@lang('marketplace::app.vendor.catalog.delete')</button>
                </form>
            @endunless
        </x-slot>
    </x-marketplace::page-header>

    @if ($product->review_note && in_array($product->status->value, ['revision', 'rejected']))
        <div class="banner {{ $product->status->value === 'rejected' ? 'danger' : 'warning' }}" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div><b>@lang('marketplace::app.vendor.onboarding.note-from-team')</b> {{ $product->review_note }}</div>
        </div>
    @elseif ($product->status->value === 'pending')
        <div class="banner info" style="margin-bottom: 16px">
            <x-marketplace::icon name="clock" class="b-icon" />

            <div>@lang('marketplace::app.vendor.catalog.pending-hint', ['date' => $product->submitted_at?->toDayDateTimeString()])</div>
        </div>
    @endif

    @if ($product->is_hidden)
        <div class="banner danger" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div>@lang('marketplace::app.vendor.catalog.hidden-hint')</div>

            <div class="b-actions"><a href="{{ route('vendor.kyc.index') }}#certificates" class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.kyc.renew')</a></div>
        </div>
    @endif

    <div class="split wide-left">
        <div class="stack-16">
            @include('marketplace::partials.product-spec')
        </div>

        <div class="stack-16">
            <section class="card" id="restock">
                <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.sections.stock')</h3></div>

                <div class="card-body stack-12">
                    <div class="row-between">
                        <span class="muted small">@lang('marketplace::app.vendor.catalog.stock')</span>

                        <span class="mono bold" style="font-size: 22px; color: var(--heading)">{{ number_format($product->stock) }}</span>
                    </div>

                    <div class="row-between">
                        <span class="muted small">@lang('marketplace::app.vendor.catalog.reorder-level')</span>

                        <span class="mono">{{ number_format($product->reorder_level) }}</span>
                    </div>

                    <form method="POST" action="{{ route('vendor.catalog.restock', $product->id) }}" class="stack-12" novalidate>
                        @csrf

                        <x-marketplace::field name="stock" :label="trans('marketplace::app.vendor.catalog.new-stock')" :hint="trans('marketplace::app.vendor.catalog.new-stock-hint')">
                            <input id="stock" name="stock" type="number" min="0" class="input mono" value="{{ old('stock', $product->stock) }}" required>
                        </x-marketplace::field>

                        <x-marketplace::field name="reorder_level" :label="trans('marketplace::app.vendor.catalog.reorder-level')">
                            <input id="reorder_level" name="reorder_level" type="number" min="0" class="input mono" value="{{ old('reorder_level', $product->reorder_level) }}">
                        </x-marketplace::field>

                        <button type="submit" class="btn btn-primary btn-block">@lang('marketplace::app.vendor.catalog.restock')</button>
                    </form>
                </div>
            </section>

            <section class="card">
                <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.history')</h3></div>

                <div class="card-body timeline">
                    <div class="tl-item done"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.vendor.catalog.created')</div><div class="xs muted">{{ $product->created_at->toDayDateTimeString() }}</div></div>

                    @if ($product->submitted_at)
                        <div class="tl-item done"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.vendor.catalog.submitted-at')</div><div class="xs muted">{{ $product->submitted_at->toDayDateTimeString() }}</div></div>
                    @endif

                    @if ($product->reviewed_at)
                        <div class="tl-item done"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.vendor.catalog.reviewed-at')</div><div class="xs muted">{{ $product->reviewed_at->toDayDateTimeString() }}</div></div>
                    @endif

                    @if ($product->published_at)
                        <div class="tl-item current"><span class="tl-dot"></span><div class="small bold">@lang('marketplace::app.vendor.catalog.published-at')</div><div class="xs muted">{{ $product->published_at->toDayDateTimeString() }}</div></div>
                    @endif
                </div>
            </section>
        </div>
    </div>
@endsection
