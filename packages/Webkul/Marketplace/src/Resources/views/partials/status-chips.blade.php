<div class="fchips" style="margin-bottom: 14px">
    <a href="{{ route($route, ['status' => 'all']) }}" class="fchip" aria-pressed="{{ $status === null ? 'true' : 'false' }}">
        @lang('marketplace::app.common.all')

        <span class="n">{{ array_sum($counts) }}</span>
    </a>

    @foreach ($cases as $case)
        <a href="{{ route($route, ['status' => $case->value]) }}" class="fchip" aria-pressed="{{ $status === $case->value ? 'true' : 'false' }}">
            @lang($langPrefix.$case->value)

            <span class="n">{{ $counts[$case->value] ?? 0 }}</span>
        </a>
    @endforeach
</div>
