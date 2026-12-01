<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Support\Collection;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\SettlementLine;

class SettlementLineRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return SettlementLine::class;
    }

    /**
     * Lines not yet in any payout, optionally for one vendor, oldest first.
     */
    public function unsettled(?int $vendorId = null): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['subOrder', 'vendor'])
            ->whereNull('payout_id')
            ->when($vendorId, fn ($query) => $query->where('vendor_id', $vendorId))
            ->orderBy('eligible_at')
            ->get();
    }
}
