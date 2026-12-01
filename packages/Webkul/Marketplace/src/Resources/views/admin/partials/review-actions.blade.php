@if (bouncer()->hasPermission('marketplace.vendors.verify'))
    <div class="row wrap" style="gap: 6px">
        @if ($record->status->value !== 'verified')
            <form method="POST" action="{{ $action }}">
                @csrf

                <input type="hidden" name="status" value="verified">

                <button type="submit" class="btn btn-success btn-xs">
                    <x-marketplace::icon name="check" :size="12" /> @lang('marketplace::app.admin.vendors.view.verify')
                </button>
            </form>
        @endif

        @if ($record->status->value !== 'rejected')
            <details class="reveal">
                <summary class="btn btn-outline-danger btn-xs">
                    <x-marketplace::icon name="x" :size="12" /> @lang('marketplace::app.admin.vendors.view.reject')
                </summary>

                <form method="POST" action="{{ $action }}" class="reject-box">
                    @csrf

                    <input type="hidden" name="status" value="rejected">

                    <input name="reason" class="input" maxlength="500" placeholder="{{ trans('marketplace::app.admin.vendors.view.reason-placeholder') }}" required>

                    <button type="submit" class="btn btn-danger btn-xs">@lang('marketplace::app.admin.vendors.view.confirm-reject')</button>
                </form>
            </details>
        @endif
    </div>
@endif
