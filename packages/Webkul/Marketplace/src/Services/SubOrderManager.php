<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Repositories\OrderItemRepository;
use Webkul\Sales\Repositories\OrderRepository;

class SubOrderManager
{
    /**
     * The actors that can close a sub-order.
     */
    public const ACTORS = ['buyer', 'vendor', 'admin', 'system'];

    /**
     * Create a new service instance.
     */
    public function __construct(
        protected StockLedger $stockLedger,
        protected OrderRepository $orderRepository,
        protected OrderItemRepository $orderItemRepository,
        protected Notifier $notifier,
        protected SubOrderRepository $subOrderRepository,
    ) {}

    /**
     * Accept the sub-order: take the stock and set the promised dispatch date from the longest lead time.
     */
    public function accept(SubOrder $subOrder): void
    {
        $this->guard($subOrder, [SubOrderStatus::AWAITING]);

        DB::transaction(function () use ($subOrder) {
            $subOrder->loadMissing('items.vendorProduct', 'vendor.capability');

            $leadDays = $subOrder->items->max(fn ($item) => $item->vendorProduct?->lead_time_days)
                ?: ($subOrder->vendor->capability?->lead_time_days ?: config('marketplace.orders.default_lead_days'));

            $this->transition($subOrder, SubOrderStatus::ACCEPTED, [
                'accepted_at' => now(),
                'promised_by' => now()->addDays($leadDays)->endOfDay(),
            ]);

            foreach ($subOrder->items as $item) {
                if (! $item->vendorProduct) {
                    continue;
                }

                $this->stockLedger->deduct($item->vendorProduct, $item->qty);

                $this->stockLedger->reconcile($item->vendorProduct);
            }

            $this->syncOrderStatus($subOrder->order);
        });

        $this->notifier->buyer($subOrder, 'accepted', ['date' => $subOrder->promised_by->toFormattedDateString()]);
    }

    /**
     * Reject an awaiting sub-order, releasing its reservation and recording any refund due.
     */
    public function reject(SubOrder $subOrder, string $reason, ?string $note, string $actor): void
    {
        $this->guard($subOrder, [SubOrderStatus::AWAITING]);

        DB::transaction(function () use ($subOrder, $reason, $note, $actor) {
            $this->transition($subOrder, SubOrderStatus::REJECTED, [
                'rejected_at' => now(),
                'rejection_reason' => $reason,
                'rejection_note' => $note,
                'rejected_by' => $actor,
            ]);

            $this->closeLines($subOrder, true, false);
        });

        $this->notifier->buyer($subOrder, 'rejected', ['reason' => trans('marketplace::app.rejection-reasons.'.$reason)]);

        if ($actor === 'system') {
            $this->notifier->vendor($subOrder->vendor, 'auto-rejected', ['number' => $subOrder->increment_id]);
        }
    }

    /**
     * Mark an accepted sub-order as in production.
     */
    public function startProduction(SubOrder $subOrder): void
    {
        $this->guard($subOrder, [SubOrderStatus::ACCEPTED]);

        $this->transition($subOrder, SubOrderStatus::IN_PRODUCTION, ['production_started_at' => now()]);
    }

    /**
     * Dispatch the sub-order with its courier details; an open cancellation request lapses.
     *
     * @param  array{courier: string, awb_number: string, packages: int, invoice_number: string}  $data
     */
    public function dispatch(SubOrder $subOrder, array $data, ?UploadedFile $invoice = null): void
    {
        $this->guard($subOrder, SubOrderStatus::inFulfilment());

        $attributes = array_merge($data, [
            'dispatched_at' => now(),
            'cancel_requested_at' => null,
            'cancel_request_reason' => null,
        ]);

        if ($invoice) {
            $attributes['invoice_path'] = $invoice->store("marketplace/vendors/{$subOrder->vendor_id}/invoices", 'local');
        }

        $this->transition($subOrder, SubOrderStatus::DISPATCHED, $attributes);

        $this->syncOrderStatus($subOrder->order);

        $this->notifier->buyer($subOrder, 'dispatched', [
            'courier' => $data['courier'],
            'awb' => $data['awb_number'],
        ]);
    }

    /**
     * Record delivery, confirmed by the buyer, the courier or an admin.
     */
    public function markDelivered(SubOrder $subOrder): void
    {
        $this->guard($subOrder, [SubOrderStatus::DISPATCHED]);

        $this->transition($subOrder, SubOrderStatus::DELIVERED, ['delivered_at' => now()]);

        $this->syncOrderStatus($subOrder->order);

        $this->notifier->buyer($subOrder, 'delivered');
    }

    /**
     * Cancel the sub-order; once accepted, only an admin or an approved buyer request may cancel it.
     */
    public function cancel(SubOrder $subOrder, string $actor, bool $cancelOrderLines = true): void
    {
        $allowed = $actor === 'buyer'
            ? [SubOrderStatus::AWAITING]
            : [SubOrderStatus::AWAITING, ...SubOrderStatus::inFulfilment()];

        $this->guard($subOrder, $allowed);

        $wasAccepted = $subOrder->status->isInFulfilment();

        DB::transaction(function () use ($subOrder, $actor, $cancelOrderLines, $wasAccepted) {
            $this->transition($subOrder, SubOrderStatus::CANCELLED, [
                'cancelled_at' => now(),
                'cancelled_by' => $actor,
            ]);

            $this->closeLines($subOrder, $cancelOrderLines, $wasAccepted);
        });

        $this->notifier->buyer($subOrder, 'cancelled');

        if ($actor !== 'vendor') {
            $this->notifier->vendor($subOrder->vendor, 'order-cancelled', ['number' => $subOrder->increment_id]);
        }
    }

    /**
     * Record the buyer's request to cancel an accepted sub-order, for the vendor or an admin to decide.
     */
    public function requestCancellation(SubOrder $subOrder, string $reason): void
    {
        $this->guard($subOrder, SubOrderStatus::inFulfilment());

        if ($subOrder->hasOpenCancelRequest()) {
            throw new ActionNotAllowed(trans('marketplace::app.orders.errors.already-requested'));
        }

        $subOrder->update(['cancel_requested_at' => now(), 'cancel_request_reason' => $reason]);

        $this->notifier->vendor($subOrder->vendor, 'cancel-requested', ['number' => $subOrder->increment_id]);

        $this->notifier->admin($subOrder->vendor, 'cancel-requested', ['number' => $subOrder->increment_id]);
    }

    /**
     * Decline the buyer's cancellation request; the sub-order carries on.
     */
    public function declineCancellation(SubOrder $subOrder): void
    {
        if (! $subOrder->hasOpenCancelRequest()) {
            throw new ActionNotAllowed(trans('marketplace::app.orders.errors.no-request'));
        }

        $subOrder->update(['cancel_requested_at' => null, 'cancel_request_reason' => null]);

        $this->notifier->buyer($subOrder, 'cancel-declined');
    }

    /**
     * Flag the sub-order late and alert the vendor and the team once.
     */
    public function flagLate(SubOrder $subOrder): void
    {
        $subOrder->update(['is_late' => true, 'late_notified_at' => now()]);

        Event::dispatch('marketplace.sub_order.late', $subOrder);

        $this->notifier->vendor($subOrder->vendor, 'late-dispatch', ['number' => $subOrder->increment_id]);

        $this->notifier->admin($subOrder->vendor, 'late-dispatch', ['number' => $subOrder->increment_id]);
    }

    /**
     * Move the sub-order to a new status, firing before and after events.
     */
    protected function transition(SubOrder $subOrder, SubOrderStatus $status, array $attributes = []): void
    {
        Event::dispatch('marketplace.sub_order.'.$status->value.'.before', $subOrder);

        $subOrder->update(array_merge($attributes, ['status' => $status]));

        Event::dispatch('marketplace.sub_order.'.$status->value.'.after', $subOrder);
    }

    /**
     * Cancel the sub-order's order lines, return accepted stock, record a refund when paid and resync.
     */
    protected function closeLines(SubOrder $subOrder, bool $cancelOrderLines, bool $returnStock): void
    {
        $subOrder->loadMissing('items.vendorProduct', 'items.orderItem', 'order.invoices');

        foreach ($subOrder->items as $item) {
            if (
                $cancelOrderLines
                && $item->orderItem
                && $item->orderItem->qty_to_cancel > 0
            ) {
                $this->orderItemRepository->update([
                    'qty_canceled' => $item->orderItem->qty_canceled + $item->orderItem->qty_to_cancel,
                ], $item->orderItem->id);
            }

            if (! $item->vendorProduct) {
                continue;
            }

            if ($returnStock) {
                $this->stockLedger->restore($item->vendorProduct, $item->qty);
            }

            $this->stockLedger->reconcile($item->vendorProduct);
        }

        if ($subOrder->order->invoices->isNotEmpty()) {
            $subOrder->update(['refund_status' => 'due', 'refund_amount' => $subOrder->base_grand_total]);
        }

        $this->syncOrderStatus($subOrder->order->fresh());
    }

    /**
     * Derive the buyer order's status from its sub-orders.
     */
    protected function syncOrderStatus(Order $order): void
    {
        $statuses = $this->subOrderRepository->findByField('order_id', $order->id)->pluck('status');

        $open = $statuses->reject(fn ($status) => $status->isClosed());

        if ($open->isEmpty()) {
            if ($order->status !== Order::STATUS_CANCELED) {
                $this->orderRepository->updateOrderStatus($order);
            }

            return;
        }

        if ($open->every(fn ($status) => $status === SubOrderStatus::DELIVERED)) {
            $this->orderRepository->updateOrderStatus($order, Order::STATUS_COMPLETED);

            return;
        }

        if ($open->contains(fn ($status) => $status !== SubOrderStatus::AWAITING)) {
            $this->orderRepository->updateOrderStatus($order, Order::STATUS_PROCESSING);
        }
    }

    /**
     * Throw unless the sub-order is in one of the allowed statuses.
     *
     * @param  SubOrderStatus[]  $allowed
     *
     * @throws ActionNotAllowed
     */
    protected function guard(SubOrder $subOrder, array $allowed): void
    {
        if (! in_array($subOrder->status, $allowed, true)) {
            throw new ActionNotAllowed(trans('marketplace::app.orders.errors.invalid-transition', [
                'status' => trans('marketplace::app.sub-order-statuses.'.$subOrder->status->value),
            ]));
        }
    }
}
