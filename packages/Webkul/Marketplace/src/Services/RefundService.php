<?php

namespace Webkul\Marketplace\Services;

use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Sales\Contracts\Order;
use Webkul\Sales\Contracts\Refund;
use Webkul\Sales\Repositories\RefundRepository;

class RefundService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected RefundRepository $refundRepository,
        protected StockLedger $stockLedger,
        protected Notifier $notifier,
    ) {}

    /**
     * Refund the sub-order's invoiced lines and shipping share as a Bagisto refund on the buyer's order.
     *
     * @throws ActionNotAllowed
     */
    public function issue(SubOrder $subOrder): void
    {
        if ($subOrder->refund_status !== 'due') {
            throw new ActionNotAllowed(trans('marketplace::app.settlements.errors.no-refund-due'));
        }

        $subOrder->loadMissing('items.orderItem', 'items.vendorProduct', 'order');

        $items = $subOrder->items
            ->filter(fn ($item) => $item->orderItem && $item->orderItem->qty_to_refund > 0)
            ->mapWithKeys(fn ($item) => [$item->order_item_id => $item->orderItem->qty_to_refund])
            ->all();

        if (! $items) {
            throw new ActionNotAllowed(trans('marketplace::app.settlements.errors.nothing-to-refund'));
        }

        $order = $subOrder->order;

        $shipping = min(
            (float) $subOrder->base_shipping_amount,
            max(0, (float) $order->base_shipping_invoiced - (float) $order->base_shipping_refunded)
        );

        $refund = $this->create($order, $items, $shipping, 0);

        $subOrder->update([
            'refund_status' => 'refunded',
            'refunded_at' => now(),
            'refund_id' => $refund->id,
        ]);

        foreach ($subOrder->items as $item) {
            if ($item->vendorProduct) {
                $this->stockLedger->reconcile($item->vendorProduct);
            }
        }

        $this->notifier->buyer($subOrder, 'refunded', ['amount' => core()->formatBasePrice($refund->base_grand_total)]);
    }

    /**
     * Refund an amount on a paid order without returning any lines, as for a complaint after delivery.
     *
     * @throws ActionNotAllowed
     */
    public function refundAmount(Order $order, float $amount): Refund
    {
        if ($amount > $this->refundableAmount($order) + 0.001) {
            throw new ActionNotAllowed(trans('marketplace::app.complaints.errors.refund-too-large', [
                'amount' => core()->formatBasePrice($this->refundableAmount($order)),
            ]));
        }

        return $this->create($order, [], 0, $amount);
    }

    /**
     * Whether the buyer has paid for the order, so a refund can be issued through it.
     */
    public function isPaid(Order $order): bool
    {
        return $order->invoices()->exists();
    }

    /**
     * What is left to refund on the order's invoiced total.
     */
    public function refundableAmount(Order $order): float
    {
        return max(0, (float) $order->base_grand_total_invoiced - (float) $order->base_grand_total_refunded);
    }

    /**
     * Create the Bagisto refund.
     *
     * @param  array<int, int>  $items
     */
    protected function create(Order $order, array $items, float $shipping, float $adjustment): Refund
    {
        return $this->refundRepository->create([
            'order_id' => $order->id,
            'refund' => [
                'items' => $items,
                'shipping' => $shipping,
                'adjustment_refund' => $adjustment,
                'adjustment_fee' => 0,
            ],
        ]);
    }
}
