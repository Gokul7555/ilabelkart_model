<div class="fchips" style="margin-bottom: 14px">
    <a href="{{ route($route, array_merge($extra, ['status' => 'all'])) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">
        @lang('marketplace::app.common.all')

        <span class="n">{{ array_sum(\Illuminate\Support\Arr::except($counts, 'late')) }}</span>
    </a>

    <a href="{{ route($route, array_merge($extra, ['status' => 'late'])) }}" class="fchip" aria-pressed="{{ $status === 'late' ? 'true' : 'false' }}">
        @lang('marketplace::app.orders.late')

        <span class="n">{{ $counts['late'] ?? 0 }}</span>
    </a>

    @foreach (\Webkul\Marketplace\Enums\SubOrderStatus::cases() as $case)
        <a href="{{ route($route, array_merge($extra, ['status' => $case->value])) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">
            @lang('marketplace::app.sub-order-statuses.'.$case->value)

            <span class="n">{{ $counts[$case->value] ?? 0 }}</span>
        </a>
    @endforeach
</div>
