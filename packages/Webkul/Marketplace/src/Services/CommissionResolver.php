<?php

namespace Webkul\Marketplace\Services;

use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Repositories\CommissionRuleRepository;

class CommissionResolver
{
    /**
     * Category rates loaded once per request.
     *
     * @var array<int, float>|null
     */
    protected ?array $categoryRates = null;

    /**
     * Create a new service instance.
     */
    public function __construct(
        protected CommissionRuleRepository $commissionRuleRepository,
        protected MarketplaceSettings $settings,
    ) {}

    /**
     * The commission percentage for a sub-order: the vendor's own rate, else the item categories' rates
     * weighted by line value, else the default rate.
     */
    public function rateFor(SubOrder $subOrder): float
    {
        if ($subOrder->vendor->commission_rate !== null) {
            return (float) $subOrder->vendor->commission_rate;
        }

        $subOrder->loadMissing('items.vendorProduct');

        $this->categoryRates ??= $this->commissionRuleRepository->ratesByCategory();

        $total = $subOrder->items->sum(fn ($item) => (float) $item->base_total);

        if ($total <= 0) {
            return $this->settings->defaultCommissionRate();
        }

        $weighted = $subOrder->items->sum(function ($item) {
            $rate = $this->categoryRates[$item->vendorProduct?->category_id] ?? $this->settings->defaultCommissionRate();

            return (float) $item->base_total * $rate;
        });

        return round($weighted / $total, 4);
    }
}
