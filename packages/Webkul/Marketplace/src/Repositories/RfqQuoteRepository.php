<?php

namespace Webkul\Marketplace\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\RfqQuote;

class RfqQuoteRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return RfqQuote::class;
    }
}
