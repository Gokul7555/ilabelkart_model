<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Carbon;

class MarketplaceSettings
{
    /**
     * The defaults used until an admin saves the marketplace configuration.
     */
    public const DEFAULTS = [
        'commission.default_rate' => 10,
        'commission.tds_rate' => 1,
        'payouts.return_window_days' => 7,
        'payouts.cycle' => 'weekly',
        'payouts.weekday' => 'monday',
        'orders.accept_within_hours' => 48,
        'orders.complaint_response_hours' => 48,
        'orders.rfq_expiry_days' => 7,
    ];

    /**
     * Read a marketplace setting from the admin configuration, falling back to its default.
     */
    public function get(string $key): mixed
    {
        $value = core()->getConfigData('marketplace.settings.'.$key);

        return ($value === null || $value === '') ? self::DEFAULTS[$key] : $value;
    }

    /**
     * The default commission percentage.
     */
    public function defaultCommissionRate(): float
    {
        return (float) $this->get('commission.default_rate');
    }

    /**
     * The TDS percentage withheld under section 194-O.
     */
    public function tdsRate(): float
    {
        return (float) $this->get('commission.tds_rate');
    }

    /**
     * Days after delivery before a sub-order becomes eligible for payout.
     */
    public function returnWindowDays(): int
    {
        return (int) $this->get('payouts.return_window_days');
    }

    /**
     * Hours a vendor has to accept a new order.
     */
    public function acceptWithinHours(): int
    {
        return (int) $this->get('orders.accept_within_hours');
    }

    /**
     * Hours a vendor has to respond to a complaint before it goes to an admin.
     */
    public function complaintResponseHours(): int
    {
        return (int) $this->get('orders.complaint_response_hours');
    }

    /**
     * Days a quote request stays open for vendors to quote and the buyer to accept.
     */
    public function rfqExpiryDays(): int
    {
        return (int) $this->get('orders.rfq_expiry_days');
    }

    /**
     * Whether a payout cycle is due on the given day.
     */
    public function isPayoutDay(\DateTimeInterface $date): bool
    {
        $date = Carbon::instance($date);

        return match ($this->get('payouts.cycle')) {
            'monthly' => $date->day === 1,
            'biweekly' => strtolower($date->englishDayOfWeek) === $this->get('payouts.weekday') && $date->weekOfYear % 2 === 0,
            default => strtolower($date->englishDayOfWeek) === $this->get('payouts.weekday'),
        };
    }
}
