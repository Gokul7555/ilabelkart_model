<div class="card">
    @if ($complaints->isEmpty())
        <div class="empty">
            <div class="e-icon"><x-marketplace::icon name="check" :size="22" /></div>

            <h4>@lang('marketplace::app.complaints.empty')</h4>
        </div>
    @else
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>@lang('marketplace::app.complaints.reference')</th>
                        @if ($showVendor)
                            <th>@lang('marketplace::app.admin.vendors.index.vendor')</th>
                        @endif
                        <th>@lang('marketplace::app.complaints.reason')</th>
                        <th class="num">@lang('marketplace::app.complaints.affected')</th>
                        <th>@lang('marketplace::app.complaints.wants')</th>
                        <th>@lang('marketplace::app.orders.deadline')</th>
                        <th>@lang('marketplace::app.vendor.catalog.status')</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($complaints as $complaint)
                        <tr class="clickable" onclick="location.href='{{ route($viewRoute, $complaint->id) }}'">
                            <td>
                                <a href="{{ route($viewRoute, $complaint->id) }}" class="t-name mono">{{ $complaint->reference }}</a>

                                <div class="t-sub">{{ $complaint->created_at->toDayDateTimeString() }}</div>
                            </td>
                            @if ($showVendor)
                                <td class="small">{{ $complaint->vendor->company_name }}</td>
                            @endif
                            <td class="small">@lang('marketplace::app.complaints.reasons.'.$complaint->reason)</td>
                            <td class="num">{{ number_format($complaint->affected_qty) }}</td>
                            <td class="small">@lang('marketplace::app.complaints.resolutions.'.$complaint->requested_resolution)</td>
                            <td class="small">
                                @if ($complaint->awaitsVendor())
                                    <span style="{{ $complaint->respond_by->lt(now()->addHours(12)) ? 'color: var(--danger); font-weight: 600' : '' }}">
                                        @lang('marketplace::app.complaints.respond-by', ['time' => $complaint->respond_by->diffForHumans()])
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td>@include('marketplace::partials.complaint-status', ['complaint' => $complaint])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @include('marketplace::partials.pager', ['paginator' => $complaints])
    @endif
</div>
