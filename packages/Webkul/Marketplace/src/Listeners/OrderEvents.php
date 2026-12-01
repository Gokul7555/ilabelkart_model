<?php

namespace Webkul\Marketplace\Listeners;

use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\SubOrderManager;
use Webkul\Marketplace\Services\SubOrderSplitter;
use Webkul\Sales\Contracts\Order;

class OrderEvents
{
    /**
     * Create a new listener instance.
     */
    public function __construct(
        protected SubOrderSplitter $subOrderSplitter,
        protected SubOrderManager $subOrderManager,
        protected SubOrderRepository $subOrderRepository,
    ) {}

    /**
     * Split a newly placed order into vendor sub-orders.
     */
    public function placed(Order $order): void
    {
        $this->subOrderSplitter->split($order);
    }

    /**
     * Cancel the open sub-orders of an order Bagisto cancelled as a whole; its lines are already cancelled.
     */
    public function cancelled(Order $order): void
    {
        $actor = request()->routeIs('shop.*') ? 'buyer' : 'admin';

        foreach ($this->subOrderRepository->findByField('order_id', $order->id) as $subOrder) {
            if (
                $subOrder->status !== SubOrderStatus::AWAITING
                && ! $subOrder->status->isInFulfilment()
            ) {
                continue;
            }

            try {
                $this->subOrderManager->cancel($subOrder, $actor, false);
            } catch (ActionNotAllowed) {
                continue;
            }
        }
    }
}
