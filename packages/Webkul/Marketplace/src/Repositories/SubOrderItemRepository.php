<?php

namespace Webkul\Marketplace\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\SubOrderItem;
use Webkul\Marketplace\Enums\SubOrderStatus;

class SubOrderItemRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return SubOrderItem::class;
    }

    /**
     * The quantity of a listing held by sub-orders the vendor has not yet accepted.
     */
    public function awaitingQtyForListing(int $vendorProductId): int
    {
        return (int) $this->model
            ->newQuery()
            ->where('vendor_product_id', $vendorProductId)
            ->whereHas('subOrder', fn ($query) => $query->where('status', SubOrderStatus::AWAITING->value))
            ->sum('qty');
    }
}
