<section class="card">
    <div class="card-head"><h3>@lang('marketplace::app.vendor.catalog.sections.basics')</h3></div>

    @if ($product->photos)
        <div class="card-body photo-grid">
            @foreach ($product->photoUrls() as $url)
                <a href="{{ $url }}" target="_blank" rel="noopener" class="photo-tile"><img src="{{ $url }}" alt="{{ $product->name }}"></a>
            @endforeach
        </div>
    @endif

    <dl class="kv card-body" @if ($product->photos) style="border-top: 1px solid var(--border)" @endif>
        <dt>@lang('marketplace::app.vendor.catalog.sku')</dt>
        <dd class="mono">{{ $product->sku }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.category')</dt>
        <dd>{{ $product->category?->name ?? '—' }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.label-type')</dt>
        <dd>@lang('marketplace::app.label-types.'.$product->label_type)</dd>

        <dt>@lang('marketplace::app.vendor.catalog.material')</dt>
        <dd>@lang('marketplace::app.materials.'.$product->material)</dd>

        <dt>@lang('marketplace::app.vendor.catalog.size')</dt>
        <dd>{{ $product->size }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.finish')</dt>
        <dd>{{ $product->finish ? trans('marketplace::app.finishes.'.$product->finish) : '—' }}</dd>

        <dt>@lang('marketplace::app.vendor.capabilities.lead-time')</dt>
        <dd>{{ $product->lead_time_days }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.required-certificate')</dt>
        <dd>{{ $product->required_certificate ? trans('marketplace::app.certificate-types.'.$product->required_certificate->value) : '—' }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.description')</dt>
        <dd style="white-space: pre-line">{{ $product->description ?: '—' }}</dd>
    </dl>
</section>

<section class="card">
    <div class="card-head">
        <h3>@lang('marketplace::app.vendor.catalog.sections.pricing')</h3>

        <span class="sub">@lang('marketplace::app.vendor.catalog.moq-summary', ['qty' => number_format($product->moq)])</span>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>@lang('marketplace::app.vendor.catalog.tier-qty')</th>
                <th class="num">@lang('marketplace::app.vendor.catalog.tier-price')</th>
                <th class="num">@lang('marketplace::app.vendor.catalog.tier-total')</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($product->tiers() as $tier)
                <tr>
                    <td class="mono">{{ number_format($tier['qty']) }}+</td>
                    <td class="num">{{ core()->formatBasePrice($tier['price']) }}</td>
                    <td class="num">{{ core()->formatBasePrice($tier['price'] * $tier['qty']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
