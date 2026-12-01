<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\Payout;
use Webkul\Marketplace\Enums\PayoutStatus;

class PayoutRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return Payout::class;
    }

    /**
     * Payout counts and net totals per status, optionally for one vendor.
     *
     * @return array<string, array{count: int, net: float}>
     */
    public function statusSummary(?int $vendorId = null): array
    {
        return $this->model
            ->newQuery()
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->select('status', DB::raw('count(*) as total'), DB::raw('sum(net_amount) as net'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($row) => [
                ($row->status instanceof PayoutStatus ? $row->status->value : $row->status) => ['count' => (int) $row->total, 'net' => (float) $row->net],
            ])
            ->all();
    }

    /**
     * Paginate payouts, newest first, optionally narrowed to a vendor and a status.
     */
    public function paginateFiltered(?int $vendorId, ?string $status, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with('vendor')
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * The net amount paid to the vendor since the given date.
     */
    public function paidSince(int $vendorId, \DateTimeInterface $since): float
    {
        return (float) $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->where('status', PayoutStatus::PAID->value)
            ->where('paid_at', '>=', $since)
            ->sum('net_amount');
    }
}
