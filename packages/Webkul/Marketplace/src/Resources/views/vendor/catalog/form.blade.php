@extends('marketplace::layouts.panel', ['panel' => 'vendor'])

@php
    $editing = $product !== null;
    $published = $editing && $product->isPublished();
    $tiers = old('tiers', $product?->tiers() ?? [['qty' => '', 'price' => '']]);
@endphp

@section('title', $editing ? trans('marketplace::app.vendor.catalog.edit-title') : trans('marketplace::app.vendor.catalog.add'))

@section('content')
    <nav class="crumbs">
        <a href="{{ route('vendor.catalog.index') }}">@lang('marketplace::app.vendor.catalog.title')</a>
        /
        <span aria-current="page">{{ $editing ? $product->name : trans('marketplace::app.vendor.catalog.add') }}</span>
    </nav>

    <x-marketplace::page-header
        icon="catalog"
        :title="$editing ? trans('marketplace::app.vendor.catalog.edit-title') : trans('marketplace::app.vendor.catalog.add')"
        :subtitle="trans('marketplace::app.vendor.catalog.form-subtitle')"
    />

    @if ($editing && $product->review_note && in_array($product->status->value, ['revision', 'rejected']))
        <div class="banner {{ $product->status->value === 'rejected' ? 'danger' : 'warning' }}" style="margin-bottom: 16px">
            <x-marketplace::icon name="alert" class="b-icon" />

            <div><b>@lang('marketplace::app.vendor.onboarding.note-from-team')</b> {{ $product->review_note }}</div>
        </div>
    @endif

    @if ($published)
        <div class="banner info" style="margin-bottom: 16px">
            <x-marketplace::icon name="info" class="b-icon" />

            <div>@lang('marketplace::app.vendor.catalog.published-edit-hint')</div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $editing ? route('vendor.catalog.update', $product->id) : route('vendor.catalog.store') }}"
        enctype="multipart/form-data"
        class="stack-16"
        novalidate
    >
        @csrf

        @if ($editing)
            @method('PUT')
        @endif

        <section class="card">
            <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.sections.basics')</h3></div>

            <div class="card-body form-grid">
                <x-marketplace::field name="name" :label="trans('marketplace::app.vendor.catalog.name')" class="span-2">
                    <input id="name" name="name" class="input" value="{{ old('name', $product?->name) }}" placeholder="{{ trans('marketplace::app.vendor.catalog.name-placeholder') }}" required>
                </x-marketplace::field>

                <x-marketplace::field name="sku" :label="trans('marketplace::app.vendor.catalog.sku')" :hint="trans('marketplace::app.vendor.catalog.sku-hint')">
                    <input id="sku" name="sku" class="input mono" value="{{ old('sku', $product?->sku) }}" maxlength="64" style="text-transform: uppercase" required>
                </x-marketplace::field>

                <x-marketplace::field name="category_id" :label="trans('marketplace::app.vendor.catalog.category')">
                    <select id="category_id" name="category_id" class="select">
                        <option value=""></option>

                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}" @selected((int) old('category_id', $product?->category_id) === $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </x-marketplace::field>

                <x-marketplace::field name="label_type" :label="trans('marketplace::app.vendor.catalog.label-type')">
                    <select id="label_type" name="label_type" class="select" required>
                        <option value=""></option>

                        @foreach (config('marketplace.label_types') as $type)
                            <option value="{{ $type }}" @selected(old('label_type', $product?->label_type) === $type)>@lang('marketplace::app.label-types.'.$type)</option>
                        @endforeach
                    </select>
                </x-marketplace::field>

                <x-marketplace::field name="material" :label="trans('marketplace::app.vendor.catalog.material')">
                    <select id="material" name="material" class="select" required>
                        <option value=""></option>

                        @foreach (config('marketplace.materials') as $material)
                            <option value="{{ $material }}" @selected(old('material', $product?->material) === $material)>@lang('marketplace::app.materials.'.$material)</option>
                        @endforeach
                    </select>
                </x-marketplace::field>

                <x-marketplace::field name="size" :label="trans('marketplace::app.vendor.catalog.size')" :hint="trans('marketplace::app.vendor.catalog.size-hint')">
                    <input id="size" name="size" class="input" value="{{ old('size', $product?->size) }}" placeholder="40 × 20 mm" required>
                </x-marketplace::field>

                <x-marketplace::field name="finish" :label="trans('marketplace::app.vendor.catalog.finish')">
                    <select id="finish" name="finish" class="select">
                        <option value=""></option>

                        @foreach (config('marketplace.finishes') as $finish)
                            <option value="{{ $finish }}" @selected(old('finish', $product?->finish) === $finish)>@lang('marketplace::app.finishes.'.$finish)</option>
                        @endforeach
                    </select>
                </x-marketplace::field>

                <x-marketplace::field name="description" :label="trans('marketplace::app.vendor.catalog.description')" class="span-2">
                    <textarea id="description" name="description" class="textarea" rows="4">{{ old('description', $product?->description) }}</textarea>
                </x-marketplace::field>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.vendor.catalog.sections.pricing')</h3>

                <span class="sub">@lang('marketplace::app.vendor.catalog.pricing-hint')</span>
            </div>

            <div class="card-body stack-16">
                <div class="form-grid">
                    <x-marketplace::field name="moq" :label="trans('marketplace::app.vendor.catalog.moq-long')">
                        <input id="moq" name="moq" type="number" min="1" class="input mono" value="{{ old('moq', $product?->moq) }}" required>
                    </x-marketplace::field>
                </div>

                <div class="field">
                    <span class="label">@lang('marketplace::app.vendor.catalog.tiers')</span>

                    <table class="tbl tier-table">
                        <thead>
                            <tr>
                                <th>@lang('marketplace::app.vendor.catalog.tier-qty')</th>
                                <th>@lang('marketplace::app.vendor.catalog.tier-price')</th>
                            </tr>
                        </thead>

                        <tbody>
                            @for ($i = 0; $i < \Webkul\Marketplace\Http\Requests\VendorProductRequest::MAX_TIERS; $i++)
                                <tr>
                                    <td><input name="tiers[{{ $i }}][qty]" type="number" min="1" class="input mono" value="{{ $tiers[$i]['qty'] ?? '' }}" aria-label="{{ trans('marketplace::app.vendor.catalog.tier-qty') }}"></td>
                                    <td><input name="tiers[{{ $i }}][price]" type="number" min="0.01" step="0.0001" class="input mono" value="{{ $tiers[$i]['price'] ?? '' }}" aria-label="{{ trans('marketplace::app.vendor.catalog.tier-price') }}"></td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>

                    @error('tiers')
                        <span class="err">{{ $message }}</span>
                    @else
                        <span class="hint">@lang('marketplace::app.vendor.catalog.tiers-hint')</span>
                    @enderror
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.sections.stock')</h3></div>

            <div class="card-body form-grid">
                @unless ($published)
                    <x-marketplace::field name="stock" :label="trans('marketplace::app.vendor.catalog.stock-long')">
                        <input id="stock" name="stock" type="number" min="0" class="input mono" value="{{ old('stock', $product?->stock ?? 0) }}" required>
                    </x-marketplace::field>
                @endunless

                <x-marketplace::field name="reorder_level" :label="trans('marketplace::app.vendor.catalog.reorder-level')" :hint="trans('marketplace::app.vendor.catalog.reorder-hint')">
                    <input id="reorder_level" name="reorder_level" type="number" min="0" class="input mono" value="{{ old('reorder_level', $product?->reorder_level ?? 0) }}" required>
                </x-marketplace::field>

                <x-marketplace::field name="lead_time_days" :label="trans('marketplace::app.vendor.capabilities.lead-time')">
                    <input id="lead_time_days" name="lead_time_days" type="number" min="1" class="input mono" value="{{ old('lead_time_days', $product?->lead_time_days ?? auth()->guard('vendor')->user()->vendor->capability?->lead_time_days) }}" required>
                </x-marketplace::field>

                <x-marketplace::field name="required_certificate" :label="trans('marketplace::app.vendor.catalog.required-certificate')" :hint="trans('marketplace::app.vendor.catalog.required-certificate-hint')">
                    <select id="required_certificate" name="required_certificate" class="select">
                        <option value="">@lang('marketplace::app.vendor.catalog.no-certificate')</option>

                        @foreach (\Webkul\Marketplace\Enums\CertificateType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(old('required_certificate', $product?->required_certificate?->value) === $type->value)>@lang('marketplace::app.certificate-types.'.$type->value)</option>
                        @endforeach
                    </select>
                </x-marketplace::field>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <h3>@lang('marketplace::app.vendor.catalog.sections.photos')</h3>

                <span class="sub">@lang('marketplace::app.vendor.catalog.photos-hint', ['max' => \Webkul\Marketplace\Http\Requests\VendorProductRequest::MAX_PHOTOS])</span>
            </div>

            <div class="card-body stack-16">
                @if ($editing && $product->photos)
                    <div class="photo-grid">
                        @foreach ($product->photos as $index => $path)
                            <label class="photo-tile">
                                <img src="{{ $product->photoUrls()[$index] }}" alt="">

                                <span class="check xs">
                                    <input type="checkbox" name="remove_photos[]" value="{{ $path }}">
                                    @lang('marketplace::app.vendor.catalog.remove-photo')
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif

                <div class="dropzone">
                    <x-marketplace::icon name="upload" :size="20" />

                    <div class="small" style="margin: 6px 0">@lang('marketplace::app.vendor.catalog.photos-drop')</div>

                    <input type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple aria-label="{{ trans('marketplace::app.vendor.catalog.sections.photos') }}">
                </div>

                @error('photos.*')
                    <span class="err">{{ $message }}</span>
                @enderror
            </div>
        </section>

        <div class="card card-pad row-between">
            <a href="{{ $editing ? route('vendor.catalog.show', $product->id) : route('vendor.catalog.index') }}" class="btn btn-secondary">@lang('marketplace::app.common.cancel')</a>

            <div class="row">
                @unless ($published)
                    <button type="submit" name="action" value="draft" class="btn btn-secondary">@lang('marketplace::app.vendor.catalog.save-draft')</button>
                @endunless

                <button type="submit" name="action" value="submit" class="btn btn-primary">@lang('marketplace::app.vendor.catalog.submit')</button>
            </div>
        </div>
    </form>
@endsection
