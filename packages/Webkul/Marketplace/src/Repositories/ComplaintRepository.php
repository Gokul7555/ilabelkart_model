<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\Complaint;
use Webkul\Marketplace\Enums\ComplaintStatus;

class ComplaintRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return Complaint::class;
    }

    /**
     * The number of complaints per status, optionally for one vendor.
     *
     * @return array<string, int>
     */
    public function statusCounts(?int $vendorId = null): array
    {
        return $this->model
            ->newQuery()
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Paginate complaints, newest first, optionally narrowed to a vendor and status.
     */
    public function paginateFiltered(?int $vendorId, ?string $status, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['subOrder', 'vendor'])
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * The open complaint on a sub-order, if any.
     */
    public function openForSubOrder(int $subOrderId): ?\Webkul\Marketplace\Models\Complaint
    {
        return $this->model
            ->newQuery()
            ->where('sub_order_id', $subOrderId)
            ->whereIn('status', array_map(fn ($status) => $status->value, ComplaintStatus::open()))
            ->first();
    }

    /**
     * Complaints the vendor did not answer in time.
     */
    public function pastResponseDeadline(): Collection
    {
        return $this->model
            ->newQuery()
            ->where('status', ComplaintStatus::RAISED->value)
            ->where('respond_by', '<', now())
            ->get();
    }

    /**
     * The vendor's complaints waiting for a response, soonest deadline first.
     */
    public function awaitingVendor(int $vendorId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->where('status', ComplaintStatus::RAISED->value)
            ->orderBy('respond_by')
            ->get();
    }

    /**
     * The refunded amount already granted on a sub-order's complaints.
     */
    public function refundedForSubOrder(int $subOrderId): float
    {
        return (float) $this->model
            ->newQuery()
            ->where('sub_order_id', $subOrderId)
            ->where('resolution', 'refund')
            ->sum('refund_amount');
    }
}
