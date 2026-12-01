<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\RfqInvite;
use Webkul\Marketplace\Enums\RfqStatus;

class RfqInviteRepository extends Repository
{
    /**
     * The vendor-side filters: requests to answer, ones quoted, won, and everything else.
     */
    public const FILTERS = ['to-answer', 'quoted', 'won', 'closed'];

    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return RfqInvite::class;
    }

    /**
     * Paginate the vendor's invites, newest first, narrowed by one of the vendor-side filters.
     */
    public function paginateForVendor(int $vendorId, ?string $filter, int $perPage = 20): LengthAwarePaginator
    {
        $receiving = array_map(fn ($status) => $status->value, RfqStatus::receiving());

        return $this->model
            ->newQuery()
            ->with('rfq')
            ->where('vendor_id', $vendorId)
            ->when($filter === 'to-answer', fn ($query) => $query
                ->whereNull('passed_at')
                ->whereHas('rfq', fn ($query) => $query->whereIn('status', $receiving))
                ->whereDoesntHave('rfq.quotes', fn ($query) => $query->where('vendor_id', $vendorId)))
            ->when($filter === 'quoted', fn ($query) => $query
                ->whereHas('rfq', fn ($query) => $query->whereIn('status', $receiving))
                ->whereHas('rfq.quotes', fn ($query) => $query->where('vendor_id', $vendorId)))
            ->when($filter === 'won', fn ($query) => $query
                ->whereHas('rfq.acceptedQuote', fn ($query) => $query->where('vendor_id', $vendorId)))
            ->when($filter === 'closed', fn ($query) => $query
                ->where(fn ($query) => $query->whereNotNull('passed_at')->orWhereHas('rfq', fn ($query) => $query->whereNotIn('status', $receiving))))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * How many requests the vendor still needs to quote on or pass.
     */
    public function countToAnswer(int $vendorId): int
    {
        return $this->paginateForVendor($vendorId, 'to-answer', 1)->total();
    }
}
