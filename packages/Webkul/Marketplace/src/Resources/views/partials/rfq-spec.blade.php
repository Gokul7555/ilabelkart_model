<section class="card">
    <div class="card-head">
        <h3>@lang('marketplace::app.rfq.spec')</h3>

        <span class="sub">@lang('marketplace::app.rfq.requested-on', ['date' => $rfq->created_at->toFormattedDateString()])</span>
    </div>

    <dl class="kv card-body">
        <dt>@lang('marketplace::app.vendor.catalog.label-type')</dt>
        <dd>@lang('marketplace::app.label-types.'.$rfq->label_type)</dd>

        <dt>@lang('marketplace::app.vendor.catalog.material')</dt>
        <dd>@lang('marketplace::app.materials.'.$rfq->material)</dd>

        <dt>@lang('marketplace::app.vendor.catalog.size')</dt>
        <dd class="mono">{{ $rfq->sizeLabel() }}</dd>

        <dt>@lang('marketplace::app.rfq.print-method')</dt>
        <dd>{{ $rfq->print_method ? trans('marketplace::app.print-methods.'.$rfq->print_method) : trans('marketplace::app.rfq.any') }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.finish')</dt>
        <dd>{{ $rfq->finish ? trans('marketplace::app.finishes.'.$rfq->finish) : '—' }}</dd>

        <dt>@lang('marketplace::app.rfq.colors')</dt>
        <dd>{{ $rfq->colors ?? '—' }}</dd>

        <dt>@lang('marketplace::app.rfq.quantity')</dt>
        <dd class="mono bold">{{ number_format($rfq->quantity) }} pcs</dd>

        <dt>@lang('marketplace::app.rfq.needed-by')</dt>
        <dd>{{ $rfq->needed_by->toFormattedDateString() }}</dd>

        <dt>@lang('marketplace::app.vendor.catalog.description')</dt>
        <dd style="white-space: pre-line">{{ $rfq->description ?: '—' }}</dd>

        <dt>@lang('marketplace::app.rfq.artwork')</dt>
        <dd>
            @forelse ($rfq->artwork ?? [] as $index => $file)
                <a href="{{ route($artworkRoute, [$rfq->id, $index]) }}" class="row" style="gap: 6px"><x-marketplace::icon name="download" :size="13" /> {{ $file['name'] }}</a>
            @empty
                —
            @endforelse
        </dd>
    </dl>
</section>
