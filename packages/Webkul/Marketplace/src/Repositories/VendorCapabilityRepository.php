<?php

namespace Webkul\Marketplace\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\VendorCapability;

class VendorCapabilityRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return VendorCapability::class;
    }
}
