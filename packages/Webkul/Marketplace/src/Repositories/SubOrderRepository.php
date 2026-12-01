<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\SubOrder;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\Marketplace\Enums\SubOrderStatus;

class SubOrderRepository extends Repository
{
    /**
     * The pseudo-status that filters to late sub-orders.
     */
    public const FILTER_LATE = 'late';

    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return SubOrder::class;
    }

    /**
     * The number of sub-orders per status plus the late count, optionally for one vendor.
     *
     * @return array<string, int>
     */
    public function statusCounts(?int $vendorId = null): array
    {
        $query = $this->model->newQuery()->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId));

        $counts = (clone $query)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();

        $counts[self::FILTER_LATE] = (clone $query)->where('is_late', true)
            ->whereIn('status', array_map(fn ($status) => $status->value, SubOrderStatus::inFulfilment()))
            ->count();

        return $counts;
    }

    /**
     * Paginate sub-orders with optional vendor, status (or "late") and order-number filters, newest first.
     */
    public function paginateFiltered(?int $vendorId, ?string $status, ?string $search, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['vendor', 'items', 'order'])
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->when($status === self::FILTER_LATE, function ($query) {
                $query->where('is_late', true)
                    ->whereIn('status', array_map(fn ($status) => $status->value, SubOrderStatus::inFulfilment()));
            })
            ->when(
                $status && $status !== self::FILTER_LATE,
                fn ($query) => $query->where('status', $status)
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('increment_id', db_grammar()->caseInsensitiveLike(), "%{$search}%")
                        ->orWhere('customer_email', db_grammar()->caseInsensitiveLike(), "%{$search}%")
                        ->orWhere('awb_number', db_grammar()->caseInsensitiveLike(), "%{$search}%");
                });
            })
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * The vendor's open sub-orders needing action: awaiting acceptance, late, or with a cancellation request.
     */
    public function needingAction(int $vendorId): Collection
    {
        return $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->where(function ($query) {
                $query->where('status', SubOrderStatus::AWAITING->value)
                    ->orWhere(function ($query) {
                        $query->whereIn('status', array_map(fn ($status) => $status->value, SubOrderStatus::inFulfilment()))
                            ->where(fn ($query) => $query->where('is_late', true)->orWhereNotNull('cancel_requested_at'));
                    });
            })
            ->orderBy('accept_by')
            ->get();
    }

    /**
     * The vendor's most recent sub-orders.
     */
    public function recentForVendor(int $vendorId, int $limit = 6): Collection
    {
        return $this->model
            ->newQuery()
            ->with('items')
            ->where('vendor_id', $vendorId)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Delivered sub-orders whose return window closed before the cutoff and that have no settlement line yet.
     */
    public function dueForSettlement(\DateTimeInterface $cutoff): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['items.vendorProduct', 'vendor'])
            ->where('status', SubOrderStatus::DELIVERED->value)
            ->where('delivered_at', '<=', $cutoff)
            ->whereDoesntHave('settlementLine')
            ->whereDoesntHave('complaints', fn ($query) => $query->whereIn('status', array_map(fn ($status) => $status->value, ComplaintStatus::open())))
            ->get();
    }

    /**
     * The vendor's delivered sub-orders still inside the return window.
     */
    public function inReturnWindow(int $vendorId, \DateTimeInterface $cutoff): Collection
    {
        return $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->where('status', SubOrderStatus::DELIVERED->value)
            ->where('delivered_at', '>', $cutoff)
            ->whereDoesntHave('settlementLine')
            ->orderBy('delivered_at')
            ->get();
    }

    /**
     * Sub-orders with a refund still to issue.
     */
    public function refundsDue(): Collection
    {
        return $this->model->newQuery()->with('vendor')->where('refund_status', 'due')->orderBy('updated_at')->get();
    }

    /**
     * Awaiting sub-orders whose acceptance deadline has passed.
     */
    public function pastAcceptDeadline(): Collection
    {
        return $this->model
            ->newQuery()
            ->where('status', SubOrderStatus::AWAITING->value)
            ->where('accept_by', '<', now())
            ->get();
    }

    /**
     * Accepted sub-orders past their promised date that are not yet flagged late.
     */
    public function newlyLate(): Collection
    {
        return $this->model
            ->newQuery()
            ->with('vendor.owner')
            ->whereIn('status', array_map(fn ($status) => $status->value, SubOrderStatus::inFulfilment()))
            ->where('is_late', false)
            ->where('promised_by', '<', now())
            ->get();
    }

    /**
     * The vendor's gross order value since the given date, excluding rejected and cancelled sub-orders.
     */
    public function orderValueSince(int $vendorId, \DateTimeInterface $since): float
    {
        return (float) $this->model
            ->newQuery()
            ->where('vendor_id', $vendorId)
            ->whereNotIn('status', [SubOrderStatus::AWAITING->value, SubOrderStatus::REJECTED->value, SubOrderStatus::CANCELLED->value])
            ->where('accepted_at', '>=', $since)
            ->sum('base_grand_total');
    }
}
