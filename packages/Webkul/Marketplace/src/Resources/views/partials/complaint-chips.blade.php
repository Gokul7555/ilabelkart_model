<div class="fchips" style="margin-bottom: 14px">
    <a href="{{ route($route, ['status' => 'all']) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">
        @lang('marketplace::app.common.all')

        <span class="n">{{ array_sum($counts) }}</span>
    </a>

    @foreach (\Webkul\Marketplace\Enums\ComplaintStatus::cases() as $case)
        <a href="{{ route($route, ['status' => $case->value]) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">
            @lang('marketplace::app.complaint-statuses.'.$case->value)

            <span class="n">{{ $counts[$case->value] ?? 0 }}</span>
        </a>
    @endforeach
</div>
