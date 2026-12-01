<section class="card">
    <div class="card-head"><h3>@lang('marketplace::app.settlements.transfer')</h3></div>

    <dl class="kv card-body">
        <dt>@lang('marketplace::app.vendor.kyc.account-holder')</dt>
        <dd>{{ $payout->bank_account_holder ?? '—' }}</dd>

        <dt>@lang('marketplace::app.vendor.kyc.account-number')</dt>
        <dd class="mono">{{ $payout->bank_account_last4 ? 'XXXX '.$payout->bank_account_last4 : '—' }}</dd>

        <dt>@lang('marketplace::app.vendor.kyc.ifsc')</dt>
        <dd class="mono">{{ $payout->bank_ifsc ?? '—' }}</dd>

        <dt>@lang('marketplace::app.settlements.released')</dt>
        <dd>{{ $payout->released_at?->toDayDateTimeString() ?? '—' }}</dd>

        <dt>@lang('marketplace::app.settlements.utr')</dt>
        <dd class="mono">{{ $payout->utr_number ?? '—' }}</dd>

        <dt>@lang('marketplace::app.settlements.paid-on')</dt>
        <dd>{{ $payout->paid_at?->toDayDateTimeString() ?? '—' }}</dd>
    </dl>
</section>
