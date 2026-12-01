<?php

namespace Webkul\Marketplace\Services;

use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Repositories\VendorProductRepository;

class CertificateGate
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected VendorProductRepository $vendorProductRepository,
        protected ProductPublisher $productPublisher,
    ) {}

    /**
     * Whether the listing's vendor holds a verified, unexpired certificate the listing needs.
     */
    public function isSatisfied(VendorProduct $listing): bool
    {
        if (! $listing->required_certificate) {
            return true;
        }

        return $listing->vendor->certificates()
            ->where('type', $listing->required_certificate->value)
            ->where('status', ReviewStatus::VERIFIED->value)
            ->whereDate('expires_on', '>=', now()->toDateString())
            ->exists();
    }

    /**
     * Re-check every published listing of the vendor that needs the certificate type, hiding or showing it.
     */
    public function refresh(int $vendorId, string $certificateType): void
    {
        foreach ($this->vendorProductRepository->requiringCertificate($vendorId, $certificateType) as $listing) {
            $hidden = ! $this->isSatisfied($listing);

            if ($listing->is_hidden === $hidden) {
                continue;
            }

            $listing->update(['is_hidden' => $hidden]);

            $this->productPublisher->syncVisibility($listing);
        }
    }
}
