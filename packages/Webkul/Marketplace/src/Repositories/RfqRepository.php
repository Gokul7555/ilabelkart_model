<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\Rfq;
use Webkul\Marketplace\Enums\RfqStatus;

class RfqRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return Rfq::class;
    }

    /**
     * Paginate requests, newest first, optionally for one buyer and status.
     */
    public function paginateFiltered(?int $customerId, ?string $status, int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['customer', 'quotes'])
            ->withCount('invites')
            ->when($customerId, fn ($query) => $query->where('customer_id', $customerId))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * The number of requests per status.
     *
     * @return array<string, int>
     */
    public function statusCounts(?int $customerId = null): array
    {
        return $this->model
            ->newQuery()
            ->when($customerId, fn ($query) => $query->where('customer_id', $customerId))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Requests still receiving quotes whose expiry has passed.
     */
    public function pastExpiry(): Collection
    {
        return $this->model
            ->newQuery()
            ->whereIn('status', array_map(fn ($status) => $status->value, RfqStatus::receiving()))
            ->where('expires_at', '<', now())
            ->get();
    }
}
