<form method="POST" action="{{ route('vendor.kyc.certificates.store') }}" enctype="multipart/form-data" class="form-grid" novalidate>
    @csrf

    @if ($certificate)
        <input type="hidden" name="certificate_id" value="{{ $certificate->id }}">
        <input type="hidden" name="type" value="{{ $certificate->type->value }}">
    @else
        <div class="field">
            <label for="type">@lang('marketplace::app.vendor.kyc.certificate-type')</label>

            <select id="type" name="type" class="select" required>
                @foreach (\Webkul\Marketplace\Enums\CertificateType::cases() as $type)
                    <option value="{{ $type->value }}" @selected(old('type') === $type->value)>@lang('marketplace::app.certificate-types.'.$type->value)</option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="field">
        <label>@lang('marketplace::app.vendor.kyc.certificate-number')</label>

        <input name="number" class="input mono" value="{{ $certificate?->number }}" required>
    </div>

    <div class="field">
        <label>@lang('marketplace::app.vendor.kyc.issued-on')</label>

        <input name="issued_on" type="date" class="input" max="{{ now()->toDateString() }}" required>
    </div>

    <div class="field">
        <label>@lang('marketplace::app.vendor.kyc.expires-on')</label>

        <input name="expires_on" type="date" class="input" min="{{ now()->addDay()->toDateString() }}" required>
    </div>

    <div class="field span-2">
        <label>@lang('marketplace::app.vendor.kyc.file')</label>

        <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required>

        <span class="hint">@lang('marketplace::app.vendor.kyc.file-hint')</span>
    </div>

    <div class="span-2">
        <button type="submit" class="btn btn-primary btn-sm">@lang('marketplace::app.vendor.kyc.submit-certificate')</button>
    </div>
</form>
