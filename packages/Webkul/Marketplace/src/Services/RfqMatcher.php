<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Collection;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\Rfq;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Repositories\VendorRepository;

class RfqMatcher
{
    /**
     * Create a new service instance.
     */
    public function __construct(protected VendorRepository $vendorRepository) {}

    /**
     * The active vendors whose declared capabilities can make the request.
     *
     * @return Collection<int, Vendor>
     */
    public function vendorsFor(Rfq $rfq): Collection
    {
        return $this->vendorRepository
            ->scopeQuery(fn ($query) => $query->whereIn('status', [VendorStatus::ACTIVE->value, VendorStatus::WARNING->value]))
            ->with(['capability', 'owner'])
            ->all()
            ->filter(fn (Vendor $vendor) => $this->canMake($vendor, $rfq))
            ->values();
    }

    /**
     * Whether the vendor's capabilities cover the request's material, print method, size, colours and volume.
     */
    public function canMake(Vendor $vendor, Rfq $rfq): bool
    {
        $capability = $vendor->capability;

        if (! $capability?->isComplete()) {
            return false;
        }

        $largest = max($rfq->width_mm, $rfq->height_mm);

        $monthsToDeliver = max(1, now()->diffInDays($rfq->needed_by) / 30);

        return in_array($rfq->material, $capability->materials ?? [], true)
            && (! $rfq->print_method || in_array($rfq->print_method, $capability->print_methods ?? [], true))
            && (! $capability->min_size_mm || $largest >= $capability->min_size_mm)
            && (! $capability->max_size_mm || $largest <= $capability->max_size_mm)
            && (! $rfq->colors || ! $capability->max_colors || $rfq->colors <= $capability->max_colors)
            && $capability->monthly_capacity * $monthsToDeliver >= $rfq->quantity;
    }
}
