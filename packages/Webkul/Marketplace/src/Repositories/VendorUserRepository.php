<?php

namespace Webkul\Marketplace\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\VendorUser;

class VendorUserRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return VendorUser::class;
    }
}
