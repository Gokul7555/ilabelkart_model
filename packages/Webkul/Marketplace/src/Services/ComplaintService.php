<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Repositories\ComplaintRepository;

class ComplaintService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected ComplaintRepository $complaintRepository,
        protected SettlementService $settlementService,
        protected RefundService $refundService,
        protected MarketplaceSettings $settings,
        protected Notifier $notifier,
    ) {}

    /**
     * The last moment the buyer can raise an issue on a delivered sub-order.
     */
    public function windowClosesAt(SubOrder $subOrder): ?Carbon
    {
        return $subOrder->delivered_at?->copy()->addDays($this->settings->returnWindowDays());
    }

    /**
     * Whether the buyer can raise an issue on the sub-order now.
     */
    public function canRaise(SubOrder $subOrder): bool
    {
        return $subOrder->status === SubOrderStatus::DELIVERED
            && $this->windowClosesAt($subOrder)?->isFuture()
            && ! $this->complaintRepository->openForSubOrder($subOrder->id)
            && ! $subOrder->settlementLine()->exists();
    }

    /**
     * Raise an issue on a delivered sub-order within the return window.
     *
     * @param  array{reason: string, requested_resolution: string, affected_qty: int, description: string}  $data
     * @param  UploadedFile[]  $photos
     *
     * @throws ActionNotAllowed
     */
    public function raise(SubOrder $subOrder, array $data, array $photos): Complaint
    {
        if (! $this->canRaise($subOrder)) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.cannot-raise'));
        }

        if ($data['affected_qty'] > $subOrder->items()->sum('qty')) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.qty-too-large'));
        }

        $complaint = $this->complaintRepository->create(array_merge($data, [
            'reference' => 'CMP-'.$subOrder->increment_id.'-'.strtoupper(substr(uniqid(), -4)),
            'sub_order_id' => $subOrder->id,
            'vendor_id' => $subOrder->vendor_id,
            'customer_id' => $subOrder->customer_id,
            'status' => ComplaintStatus::RAISED,
            'respond_by' => now()->addHours($this->settings->complaintResponseHours()),
            'photos' => array_map(
                fn ($photo) => $photo->store("marketplace/vendors/{$subOrder->vendor_id}/complaints", 'local'),
                $photos
            ),
        ]));

        Event::dispatch('marketplace.complaint.raise.after', $complaint);

        $replace = ['reference' => $complaint->reference, 'number' => $subOrder->increment_id];

        $this->notifier->vendor($subOrder->vendor, 'complaint-raised', array_merge($replace, ['hours' => $this->settings->complaintResponseHours()]));

        $this->notifier->admin($subOrder->vendor, 'complaint-raised', $replace);

        return $complaint;
    }

    /**
     * The vendor accepts the complaint and grants a refund or a reprint.
     *
     * @throws ActionNotAllowed
     */
    public function vendorAccept(Complaint $complaint, string $resolution, ?float $amount, ?string $note): void
    {
        $this->guard($complaint, [ComplaintStatus::RAISED]);

        $complaint->update([
            'vendor_response' => 'accept',
            'vendor_note' => $note,
            'vendor_responded_at' => now(),
        ]);

        $this->resolve($complaint, $resolution, $amount, 'vendor');
    }

    /**
     * The vendor disputes the complaint, sending it to an admin.
     *
     * @throws ActionNotAllowed
     */
    public function vendorDispute(Complaint $complaint, string $note): void
    {
        $this->guard($complaint, [ComplaintStatus::RAISED]);

        $complaint->update([
            'vendor_response' => 'dispute',
            'vendor_note' => $note,
            'vendor_responded_at' => now(),
        ]);

        $this->escalate($complaint, 'vendor');
    }

    /**
     * Send complaints the vendor did not answer in time to an admin; returns how many.
     */
    public function escalateOverdue(): int
    {
        $count = 0;

        foreach ($this->complaintRepository->pastResponseDeadline() as $complaint) {
            $this->escalate($complaint, 'system');

            $count++;
        }

        return $count;
    }

    /**
     * An admin decides the complaint: refund, reprint or reject.
     *
     * @throws ActionNotAllowed
     */
    public function adminDecide(Complaint $complaint, string $decision, ?float $amount, string $note, int $adminId): void
    {
        $this->guard($complaint, ComplaintStatus::open());

        $complaint->update(['admin_note' => $note, 'decided_by' => $adminId]);

        if ($decision === 'reject') {
            $this->transition($complaint, ComplaintStatus::REJECTED, [
                'resolution' => 'rejected',
                'resolved_by' => 'admin',
                'resolved_at' => now(),
            ]);

            $this->notifyOutcome($complaint);

            return;
        }

        $this->resolve($complaint, $decision, $amount, 'admin');
    }

    /**
     * Record the replacement shipment for a reprint.
     *
     * @throws ActionNotAllowed
     */
    public function markReprintDispatched(Complaint $complaint, string $courier, string $awb): void
    {
        if (
            $complaint->resolution !== 'reprint'
            || $complaint->reprint_dispatched_at
        ) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.no-reprint'));
        }

        $complaint->update([
            'reprint_courier' => $courier,
            'reprint_awb' => $awb,
            'reprint_dispatched_at' => now(),
        ]);

        $this->notifier->buyer($complaint->subOrder, 'reprint-dispatched', [
            'reference' => $complaint->reference,
            'courier' => $courier,
            'awb' => $awb,
        ]);
    }

    /**
     * Record that a refund the system could not pay through the order was paid another way.
     *
     * @throws ActionNotAllowed
     */
    public function markRefundedManually(Complaint $complaint): void
    {
        if ($complaint->refund_status !== 'due') {
            throw new ActionNotAllowed(trans('marketplace::app.settlements.errors.no-refund-due'));
        }

        $complaint->update(['refund_status' => 'refunded', 'refunded_at' => now()]);
    }

    /**
     * The most that can still be refunded on the complaint's sub-order.
     */
    public function maxRefund(Complaint $complaint): float
    {
        $subOrder = $complaint->subOrder;

        return max(0, round((float) $subOrder->base_grand_total - $this->complaintRepository->refundedForSubOrder($subOrder->id), 2));
    }

    /**
     * A suggested refund: the affected pieces at the price paid, including their GST, within what is left.
     */
    public function suggestedRefund(Complaint $complaint): float
    {
        $subOrder = $complaint->subOrder;

        $qty = max(1, (int) $subOrder->items()->sum('qty'));

        $perPiece = ((float) $subOrder->base_sub_total + (float) $subOrder->base_tax_amount - (float) $subOrder->base_discount_amount) / $qty;

        return min($this->maxRefund($complaint), round($perPiece * $complaint->affected_qty, 2));
    }

    /**
     * Resolve with a refund or reprint; a refund is paid to the buyer and deducted from the vendor's next payout.
     *
     * @throws ActionNotAllowed
     */
    protected function resolve(Complaint $complaint, string $resolution, ?float $amount, string $actor): void
    {
        if (! in_array($resolution, Complaint::RESOLUTIONS, true)) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.invalid-resolution'));
        }

        $amount = $resolution === 'refund' ? round((float) ($amount ?? $this->suggestedRefund($complaint)), 2) : 0.0;

        if (
            $resolution === 'refund'
            && ($amount <= 0 || $amount > $this->maxRefund($complaint))
        ) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.refund-too-large', [
                'amount' => core()->formatBasePrice($this->maxRefund($complaint)),
            ]));
        }

        DB::transaction(function () use ($complaint, $resolution, $amount, $actor) {
            $this->transition($complaint, ComplaintStatus::RESOLVED, [
                'resolution' => $resolution,
                'resolved_by' => $actor,
                'resolved_at' => now(),
                'refund_amount' => $amount,
            ]);

            if ($resolution !== 'refund') {
                return;
            }

            $this->settlementService->addRefundDeduction($complaint);

            $order = $complaint->subOrder->order;

            if (! $this->refundService->isPaid($order)) {
                $complaint->update(['refund_status' => 'due']);

                return;
            }

            $refund = $this->refundService->refundAmount($order, $amount);

            $complaint->update(['refund_status' => 'refunded', 'refund_id' => $refund->id, 'refunded_at' => now()]);
        });

        $this->notifyOutcome($complaint);
    }

    /**
     * Move the complaint to the admin dispute queue.
     */
    protected function escalate(Complaint $complaint, string $actor): void
    {
        $this->transition($complaint, ComplaintStatus::DISPUTED, ['escalated_at' => now(), 'escalated_by' => $actor]);

        $replace = ['reference' => $complaint->reference, 'number' => $complaint->subOrder->increment_id];

        $this->notifier->admin($complaint->vendor, 'complaint-disputed', $replace);

        $this->notifier->buyer($complaint->subOrder, 'complaint-disputed', $replace);
    }

    /**
     * Tell the buyer and the vendor how the complaint ended.
     */
    protected function notifyOutcome(Complaint $complaint): void
    {
        $replace = [
            'reference' => $complaint->reference,
            'number' => $complaint->subOrder->increment_id,
            'outcome' => trans('marketplace::app.complaints.resolutions.'.$complaint->resolution),
            'amount' => core()->formatBasePrice($complaint->refund_amount),
        ];

        $this->notifier->buyer($complaint->subOrder, 'complaint-'.$complaint->resolution, $replace);

        $this->notifier->vendor($complaint->vendor, 'complaint-closed', $replace, $complaint->admin_note);
    }

    /**
     * Move the complaint to a new status, firing before and after events.
     */
    protected function transition(Complaint $complaint, ComplaintStatus $status, array $attributes): void
    {
        Event::dispatch('marketplace.complaint.'.$status->value.'.before', $complaint);

        $complaint->update(array_merge($attributes, ['status' => $status]));

        Event::dispatch('marketplace.complaint.'.$status->value.'.after', $complaint);
    }

    /**
     * Throw unless the complaint is in one of the allowed statuses.
     *
     * @param  ComplaintStatus[]  $allowed
     *
     * @throws ActionNotAllowed
     */
    protected function guard(Complaint $complaint, array $allowed): void
    {
        if (! in_array($complaint->status, $allowed, true)) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.invalid-transition', [
                'status' => trans('marketplace::app.complaint-statuses.'.$complaint->status->value),
            ]));
        }
    }
}
