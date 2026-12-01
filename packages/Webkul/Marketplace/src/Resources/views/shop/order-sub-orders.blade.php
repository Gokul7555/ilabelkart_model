@php
    $subOrders = app(\Webkul\Marketplace\Repositories\SubOrderRepository::class)->with(['vendor', 'items', 'complaints'])->findByField('order_id', $order->id);

    $complaintService = app(\Webkul\Marketplace\Services\ComplaintService::class);
@endphp

@if ($subOrders->isNotEmpty())
    <style>
        .ilk-subs{display:grid;gap:12px;margin:0 0 24px}
        .ilk-subs h3{font-size:18px;font-weight:600;margin:0}
        .ilk-sub{border:1px solid #e4e4e7;border-radius:12px;padding:14px 16px;display:grid;gap:8px;background:#fff}
        .ilk-row{display:flex;flex-wrap:wrap;align-items:center;gap:8px;justify-content:space-between}
        .ilk-pill{display:inline-block;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:600;background:#f1f5f9;color:#334155}
        .ilk-pill.green{background:#ecfdf5;color:#065f46}.ilk-pill.amber{background:#fffbeb;color:#92400e}.ilk-pill.red{background:#fef2f2;color:#991b1b}.ilk-pill.blue,.ilk-pill.indigo{background:#f0fdfa;color:#115e59}.ilk-pill.violet{background:#f5f3ff;color:#5b21b6}
        .ilk-muted{color:#71717a;font-size:13px}
        .ilk-mono{font-family:ui-monospace,Menlo,monospace}
        .ilk-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
        .ilk-btn{border:1px solid #d4d4d8;border-radius:999px;padding:6px 14px;font-size:13px;font-weight:600;background:#fff;cursor:pointer}
        .ilk-btn.primary{background:#0f766e;border-color:#0f766e;color:#fff}
        .ilk-btn.danger{color:#b91c1c;border-color:#fecaca}
        .ilk-input{border:1px solid #d4d4d8;border-radius:8px;padding:6px 10px;font-size:13px;min-width:240px}
        .ilk-flash{border-radius:8px;padding:8px 12px;font-size:13px}
        .ilk-flash.error{background:#fef2f2;color:#991b1b}.ilk-flash.success{background:#ecfdf5;color:#065f46}
        .ilk-issue{border-top:1px dashed #e4e4e7;padding-top:8px;display:grid;gap:6px;font-size:13px}
        .ilk-form{display:grid;gap:8px;grid-template-columns:repeat(2,minmax(0,1fr));margin-top:8px}
        .ilk-form .full{grid-column:1/-1}
        .ilk-form label{display:grid;gap:4px;font-size:12px;font-weight:600;color:#52525b}
        .ilk-form select,.ilk-form textarea,.ilk-form input[type=number]{border:1px solid #d4d4d8;border-radius:8px;padding:6px 10px;font-size:13px;font-weight:400}
        details.ilk-raise>summary{cursor:pointer;list-style:none;display:inline-block}
        .ilk-errors{color:#991b1b;font-size:12px;margin:0;padding-left:16px}
    </style>

    <div class="ilk-subs">
        <h3>@lang('marketplace::app.shop.vendor-shipments')</h3>

        @foreach (['error', 'success'] as $type)
            @if (session($type))
                <div class="ilk-flash {{ $type }}">{{ session($type) }}</div>
            @endif
        @endforeach

        @foreach ($subOrders as $subOrder)
            <div class="ilk-sub">
                <div class="ilk-row">
                    <div>
                        <strong class="ilk-mono">{{ $subOrder->increment_id }}</strong>

                        <span class="ilk-muted">· {{ $subOrder->vendor->company_name }} · @lang('marketplace::app.orders.items-count', ['count' => number_format($subOrder->items->sum('qty'))])</span>
                    </div>

                    <span class="ilk-pill {{ $subOrder->status->tone() }}">@lang('marketplace::app.sub-order-statuses.'.$subOrder->status->value)</span>
                </div>

                <div class="ilk-muted">
                    @if ($subOrder->status->value === 'awaiting')
                        @lang('marketplace::app.shop.awaiting-hint', ['time' => $subOrder->accept_by->diffForHumans()])
                    @elseif ($subOrder->status->isInFulfilment())
                        @lang('marketplace::app.shop.promised', ['date' => $subOrder->promised_by->toFormattedDateString()])
                    @elseif ($subOrder->status->value === 'dispatched')
                        @lang('marketplace::app.shop.tracking', ['courier' => $subOrder->courier]) <span class="ilk-mono">{{ $subOrder->awb_number }}</span> · @lang('marketplace::app.orders.packages-count', ['count' => $subOrder->packages])
                    @elseif ($subOrder->status->value === 'delivered')
                        @lang('marketplace::app.shop.delivered-on', ['date' => $subOrder->delivered_at->toFormattedDateString()])
                    @elseif ($subOrder->status->value === 'rejected')
                        @lang('marketplace::app.shop.rejected-hint', ['reason' => trans('marketplace::app.rejection-reasons.'.$subOrder->rejection_reason)])
                    @else
                        @lang('marketplace::app.shop.cancelled-hint')
                    @endif

                    @if ($subOrder->refund_status === 'due')
                        · @lang('marketplace::app.shop.refund-due', ['amount' => core()->formatBasePrice($subOrder->refund_amount)])
                    @endif
                </div>

                <div class="ilk-actions">
                    @if ($subOrder->status->value === 'awaiting')
                        <form method="POST" action="{{ route('marketplace.shop.sub_orders.cancel', $subOrder->id) }}" onsubmit="return confirm('{{ trans('marketplace::app.shop.cancel-confirm') }}')">
                            @csrf

                            <button type="submit" class="ilk-btn danger">@lang('marketplace::app.shop.cancel')</button>
                        </form>
                    @elseif ($subOrder->status->isInFulfilment() && ! $subOrder->hasOpenCancelRequest())
                        <form method="POST" action="{{ route('marketplace.shop.sub_orders.cancellation', $subOrder->id) }}" class="ilk-actions">
                            @csrf

                            <input name="reason" class="ilk-input" maxlength="500" required placeholder="{{ trans('marketplace::app.shop.cancel-reason') }}" aria-label="{{ trans('marketplace::app.shop.cancel-reason') }}">

                            <button type="submit" class="ilk-btn">@lang('marketplace::app.shop.request-cancel')</button>
                        </form>
                    @elseif ($subOrder->hasOpenCancelRequest())
                        <span class="ilk-muted">@lang('marketplace::app.shop.cancel-pending')</span>
                    @elseif ($subOrder->status->value === 'dispatched')
                        <form method="POST" action="{{ route('marketplace.shop.sub_orders.delivered', $subOrder->id) }}">
                            @csrf

                            <button type="submit" class="ilk-btn primary">@lang('marketplace::app.shop.confirm-delivery')</button>
                        </form>
                    @endif

                    @if ($subOrder->invoice_path)
                        <a href="{{ route('marketplace.shop.sub_orders.invoice', $subOrder->id) }}" class="ilk-btn">@lang('marketplace::app.shop.gst-invoice')</a>
                    @endif
                </div>

                @foreach ($subOrder->complaints as $complaint)
                    <div class="ilk-issue">
                        <div class="ilk-row">
                            <span><strong class="ilk-mono">{{ $complaint->reference }}</strong> · @lang('marketplace::app.complaints.reasons.'.$complaint->reason) · {{ number_format($complaint->affected_qty) }} pcs</span>

                            <span class="ilk-pill {{ $complaint->status->tone() }}">@lang('marketplace::app.complaint-statuses.'.$complaint->status->value)</span>
                        </div>

                        <div class="ilk-muted">
                            @if ($complaint->status->value === 'raised')
                                @lang('marketplace::app.shop.complaint-raised', ['time' => $complaint->respond_by->diffForHumans()])
                            @elseif ($complaint->status->value === 'disputed')
                                @lang('marketplace::app.shop.complaint-disputed')
                            @elseif ($complaint->resolution === 'refund')
                                @lang('marketplace::app.shop.complaint-refund', ['amount' => core()->formatBasePrice($complaint->refund_amount)])
                            @elseif ($complaint->resolution === 'reprint')
                                @lang('marketplace::app.shop.complaint-reprint')

                                @if ($complaint->reprint_dispatched_at)
                                    {{ $complaint->reprint_courier }} <span class="ilk-mono">{{ $complaint->reprint_awb }}</span>
                                @endif
                            @else
                                @lang('marketplace::app.shop.complaint-rejected')
                            @endif

                            @if ($complaint->vendor_note)
                                <div>@lang('marketplace::app.shop.vendor-said', ['note' => $complaint->vendor_note])</div>
                            @endif

                            @if ($complaint->admin_note)
                                <div>@lang('marketplace::app.shop.team-said', ['note' => $complaint->admin_note])</div>
                            @endif
                        </div>
                    </div>
                @endforeach

                @if ($complaintService->canRaise($subOrder))
                    <details class="ilk-raise" @if ($errors->hasAny(['reason', 'affected_qty', 'description', 'photos', 'photos.*'])) open @endif>
                        <summary class="ilk-btn danger">@lang('marketplace::app.shop.raise-issue')</summary>

                        <form method="POST" action="{{ route('marketplace.shop.complaints.store', $subOrder->id) }}" enctype="multipart/form-data" class="ilk-form">
                            @csrf

                            <p class="ilk-muted full">@lang('marketplace::app.shop.raise-hint', ['date' => $complaintService->windowClosesAt($subOrder)->toFormattedDateString()])</p>

                            @if ($errors->hasAny(['reason', 'affected_qty', 'description', 'photos', 'photos.*']))
                                <ul class="ilk-errors full">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <label>
                                @lang('marketplace::app.complaints.reason')

                                <select name="reason" required>
                                    @foreach (\Webkul\Marketplace\Models\Complaint::REASONS as $reason)
                                        <option value="{{ $reason }}">@lang('marketplace::app.complaints.reasons.'.$reason)</option>
                                    @endforeach
                                </select>
                            </label>

                            <label>
                                @lang('marketplace::app.complaints.wants')

                                <select name="requested_resolution" required>
                                    @foreach (\Webkul\Marketplace\Models\Complaint::RESOLUTIONS as $resolution)
                                        <option value="{{ $resolution }}">@lang('marketplace::app.complaints.resolutions.'.$resolution)</option>
                                    @endforeach
                                </select>
                            </label>

                            <label>
                                @lang('marketplace::app.complaints.affected')

                                <input type="number" name="affected_qty" min="1" max="{{ $subOrder->items->sum('qty') }}" value="{{ old('affected_qty') }}" required>
                            </label>

                            <label>
                                @lang('marketplace::app.shop.photos')

                                <input type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple required>
                            </label>

                            <label class="full">
                                @lang('marketplace::app.complaints.description')

                                <textarea name="description" rows="3" maxlength="2000" required>{{ old('description') }}</textarea>
                            </label>

                            <div class="full"><button type="submit" class="ilk-btn primary">@lang('marketplace::app.shop.submit-issue')</button></div>
                        </form>
                    </details>
                @endif
            </div>
        @endforeach
    </div>
@endif
