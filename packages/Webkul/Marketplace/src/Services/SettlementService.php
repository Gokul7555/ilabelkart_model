<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Enums\PayoutStatus;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Models\Payout;
use Webkul\Marketplace\Models\SettlementLine;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Repositories\PayoutRepository;
use Webkul\Marketplace\Repositories\SettlementLineRepository;
use Webkul\Marketplace\Repositories\SubOrderRepository;

class SettlementService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected SettlementLineRepository $settlementLineRepository,
        protected PayoutRepository $payoutRepository,
        protected CommissionResolver $commissionResolver,
        protected MarketplaceSettings $settings,
        protected Notifier $notifier,
    ) {}

    /**
     * Create settlement lines for delivered sub-orders whose return window has closed; returns how many.
     */
    public function markEligible(): int
    {
        $count = 0;

        foreach ($this->subOrderRepository->dueForSettlement(now()->subDays($this->settings->returnWindowDays())) as $subOrder) {
            $gross = (float) $subOrder->base_grand_total;

            $commissionRate = $this->commissionResolver->rateFor($subOrder);

            $tdsRate = $this->settings->tdsRate();

            $commission = round($gross * $commissionRate / 100, 2);

            $tds = round($gross * $tdsRate / 100, 2);

            $this->settlementLineRepository->create([
                'vendor_id' => $subOrder->vendor_id,
                'sub_order_id' => $subOrder->id,
                'type' => SettlementLine::TYPE_ORDER,
                'description' => trans('marketplace::app.settlements.line-order', ['number' => $subOrder->increment_id]),
                'gross_amount' => $gross,
                'commission_rate' => $commissionRate,
                'commission_amount' => $commission,
                'tds_rate' => $tdsRate,
                'tds_amount' => $tds,
                'net_amount' => round($gross - $commission - $tds, 2),
                'eligible_at' => now(),
            ]);

            $count++;
        }

        return $count;
    }

    /**
     * Record a manual credit (positive) or debit (negative) for the vendor's next payout.
     */
    public function addAdjustment(Vendor $vendor, float $amount, string $description, ?int $adminId): SettlementLine
    {
        return $this->settlementLineRepository->create([
            'vendor_id' => $vendor->id,
            'type' => SettlementLine::TYPE_ADJUSTMENT,
            'description' => $description,
            'gross_amount' => 0,
            'net_amount' => round($amount, 2),
            'eligible_at' => now(),
            'created_by' => $adminId,
        ]);
    }

    /**
     * Deduct a refund granted on a complaint from the vendor's next payout.
     */
    public function addRefundDeduction(Complaint $complaint): SettlementLine
    {
        return $this->settlementLineRepository->create([
            'vendor_id' => $complaint->vendor_id,
            'complaint_id' => $complaint->id,
            'type' => SettlementLine::TYPE_REFUND,
            'description' => trans('marketplace::app.settlements.line-refund', [
                'reference' => $complaint->reference,
                'number' => $complaint->subOrder->increment_id,
            ]),
            'gross_amount' => 0,
            'net_amount' => -round((float) $complaint->refund_amount, 2),
            'eligible_at' => now(),
        ]);
    }

    /**
     * Group every unsettled line into one payout per vendor; a vendor whose total is not positive carries forward.
     *
     * @return Payout[]
     */
    public function runCycle(): array
    {
        $payouts = [];

        foreach ($this->settlementLineRepository->unsettled()->groupBy('vendor_id') as $lines) {
            if ($lines->sum('net_amount') <= 0) {
                continue;
            }

            $payouts[] = DB::transaction(fn () => $this->createPayout($lines->first()->vendor, $lines));
        }

        return $payouts;
    }

    /**
     * Release an in-cycle payout for bank transfer; the vendor's bank account must be verified.
     */
    public function release(Payout $payout, int $adminId): void
    {
        $this->guard($payout, [PayoutStatus::IN_CYCLE]);

        $account = $payout->vendor->bankAccount;

        if ($account?->status !== ReviewStatus::VERIFIED) {
            throw new ActionNotAllowed(trans('marketplace::app.settlements.errors.bank-unverified'));
        }

        $this->transition($payout, PayoutStatus::PROCESSING, array_merge($this->bankSnapshot($payout->vendor), [
            'released_at' => now(),
            'released_by' => $adminId,
        ]));
    }

    /**
     * Record the bank transfer's UTR and mark the payout paid.
     */
    public function markPaid(Payout $payout, string $utr, int $adminId): void
    {
        $this->guard($payout, [PayoutStatus::PROCESSING]);

        $this->transition($payout, PayoutStatus::PAID, [
            'utr_number' => $utr,
            'paid_at' => now(),
            'paid_by' => $adminId,
        ]);

        $this->notifier->vendor($payout->vendor, 'payout-paid', [
            'amount' => core()->formatBasePrice($payout->net_amount),
            'reference' => $payout->reference,
            'utr' => $utr,
        ]);
    }

    /**
     * Put a payout on hold with a reason, for example a bank issue or a dispute.
     */
    public function hold(Payout $payout, string $reason): void
    {
        $this->guard($payout, [PayoutStatus::IN_CYCLE, PayoutStatus::PROCESSING]);

        $this->transition($payout, PayoutStatus::ON_HOLD, ['hold_reason' => $reason, 'held_at' => now()]);

        $this->notifier->vendor($payout->vendor, 'payout-on-hold', ['reference' => $payout->reference], $reason);
    }

    /**
     * Return a held payout to the cycle for release.
     */
    public function resume(Payout $payout): void
    {
        $this->guard($payout, [PayoutStatus::ON_HOLD]);

        $this->transition($payout, PayoutStatus::IN_CYCLE, ['hold_reason' => null, 'held_at' => null]);
    }

    /**
     * Create the payout for a vendor's lines, holding it straight away when the bank account is unverified.
     */
    protected function createPayout(Vendor $vendor, $lines): Payout
    {
        $bankVerified = $vendor->bankAccount?->status === ReviewStatus::VERIFIED;

        $payout = $this->payoutRepository->create(array_merge([
            'vendor_id' => $vendor->id,
            'reference' => 'PO-'.now()->format('Ymd').'-V'.$vendor->id.'-'.strtoupper(substr(uniqid(), -4)),
            'period_end' => now()->toDateString(),
            'status' => $bankVerified ? PayoutStatus::IN_CYCLE : PayoutStatus::ON_HOLD,
            'line_count' => $lines->count(),
            'gross_amount' => $lines->sum('gross_amount'),
            'commission_amount' => $lines->sum('commission_amount'),
            'tds_amount' => $lines->sum('tds_amount'),
            'adjustment_amount' => $lines->whereIn('type', [SettlementLine::TYPE_ADJUSTMENT, SettlementLine::TYPE_REFUND])->sum('net_amount'),
            'net_amount' => $lines->sum('net_amount'),
            'hold_reason' => $bankVerified ? null : trans('marketplace::app.settlements.errors.bank-unverified'),
            'held_at' => $bankVerified ? null : now(),
        ], $this->bankSnapshot($vendor)));

        foreach ($lines as $line) {
            $line->update(['payout_id' => $payout->id]);
        }

        Event::dispatch('marketplace.payout.create.after', $payout);

        return $payout;
    }

    /**
     * The vendor's current bank details, copied onto the payout.
     */
    protected function bankSnapshot(Vendor $vendor): array
    {
        $account = $vendor->bankAccount;

        return [
            'bank_account_holder' => $account?->account_holder,
            'bank_account_last4' => $account?->account_last4,
            'bank_ifsc' => $account?->ifsc,
            'bank_name' => $account?->bank_name,
        ];
    }

    /**
     * Move the payout to a new status, firing before and after events.
     */
    protected function transition(Payout $payout, PayoutStatus $status, array $attributes): void
    {
        Event::dispatch('marketplace.payout.'.$status->value.'.before', $payout);

        $payout->update(array_merge($attributes, ['status' => $status]));

        Event::dispatch('marketplace.payout.'.$status->value.'.after', $payout);
    }

    /**
     * Throw unless the payout is in one of the allowed statuses.
     *
     * @param  PayoutStatus[]  $allowed
     *
     * @throws ActionNotAllowed
     */
    protected function guard(Payout $payout, array $allowed): void
    {
        if (! in_array($payout->status, $allowed, true)) {
            throw new ActionNotAllowed(trans('marketplace::app.settlements.errors.invalid-transition', [
                'status' => trans('marketplace::app.payout-statuses.'.$payout->status->value),
            ]));
        }
    }
}
