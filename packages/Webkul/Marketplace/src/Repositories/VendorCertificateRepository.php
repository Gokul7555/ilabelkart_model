<?php

namespace Webkul\Marketplace\Repositories;

use Illuminate\Support\Collection;
use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\VendorCertificate;
use Webkul\Marketplace\Enums\ReviewStatus;

class VendorCertificateRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return VendorCertificate::class;
    }

    /**
     * Verified certificates expiring within the warning window whose owners have not yet been warned.
     */
    public function dueForExpiryWarning(int $days): Collection
    {
        return $this->model
            ->newQuery()
            ->with('vendor.owner')
            ->where('status', ReviewStatus::VERIFIED->value)
            ->whereNull('expiry_notified_at')
            ->whereDate('expires_on', '<=', now()->addDays($days)->toDateString())
            ->whereDate('expires_on', '>=', now()->toDateString())
            ->get();
    }

    /**
     * Certificates past their expiry date that are not yet marked expired.
     */
    public function overdue(): Collection
    {
        return $this->model
            ->newQuery()
            ->with('vendor.owner')
            ->where('status', '!=', ReviewStatus::EXPIRED->value)
            ->whereDate('expires_on', '<', now()->toDateString())
            ->get();
    }
}
