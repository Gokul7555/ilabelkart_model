<?php

namespace Webkul\Marketplace\Providers;

use Webkul\Core\Providers\CoreModuleServiceProvider;
use Webkul\Marketplace\Models\CommissionRule;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Models\Payout;
use Webkul\Marketplace\Models\Rfq;
use Webkul\Marketplace\Models\RfqInvite;
use Webkul\Marketplace\Models\RfqQuote;
use Webkul\Marketplace\Models\SettlementLine;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\SubOrderItem;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Models\VendorBankAccount;
use Webkul\Marketplace\Models\VendorCapability;
use Webkul\Marketplace\Models\VendorCertificate;
use Webkul\Marketplace\Models\VendorDocument;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Models\VendorUser;

class ModuleServiceProvider extends CoreModuleServiceProvider
{
    /**
     * Models registered with Concord for this module.
     *
     * @var class-string[]
     */
    protected $models = [
        CommissionRule::class,
        Complaint::class,
        Payout::class,
        Rfq::class,
        RfqInvite::class,
        RfqQuote::class,
        SettlementLine::class,
        SubOrder::class,
        SubOrderItem::class,
        Vendor::class,
        VendorBankAccount::class,
        VendorCapability::class,
        VendorCertificate::class,
        VendorDocument::class,
        VendorProduct::class,
        VendorUser::class,
    ];
}
