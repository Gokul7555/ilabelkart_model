<?php

namespace Webkul\Marketplace\Listeners;

use Webkul\Marketplace\Models\VendorCertificate;
use Webkul\Marketplace\Services\CertificateGate;

class RefreshCertificateProducts
{
    /**
     * Create a new listener instance.
     */
    public function __construct(protected CertificateGate $certificateGate) {}

    /**
     * Hide or show the vendor's products that need the certificate's type after it expires or is reviewed.
     */
    public function handle(VendorCertificate $certificate): void
    {
        $this->certificateGate->refresh($certificate->vendor_id, $certificate->type->value);
    }
}
