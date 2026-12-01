<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Repositories\VendorProductRepository;
use Webkul\Sales\Contracts\Order;

class SubOrderSplitter
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected VendorProductRepository $vendorProductRepository,
        protected StockLedger $stockLedger,
        protected Notifier $notifier,
        protected MarketplaceSettings $settings,
        protected SubOrderManager $subOrderManager,
        protected RfqService $rfqService,
    ) {}

    /**
     * Create one sub-order per vendor for the marketplace lines of a newly placed order.
     */
    public function split(Order $order): void
    {
        if ($this->subOrderRepository->findOneByField('order_id', $order->id)) {
            return;
        }

        $lines = $order->items
            ->whereNull('parent_id')
            ->map(fn ($item) => [
                'item' => $item,
                'listing' => $this->vendorProductRepository->findOneByField('product_id', $item->product_id),
            ])
            ->filter(fn ($line) => $line['listing'] !== null)
            ->groupBy(fn ($line) => $line['listing']->vendor_id);

        $orderSubTotal = max((float) $order->base_sub_total, 0.0001);

        $sequence = 0;

        foreach ($lines as $vendorId => $vendorLines) {
            $subTotal = $vendorLines->sum(fn ($line) => (float) $line['item']->base_total);

            $tax = $vendorLines->sum(fn ($line) => (float) $line['item']->base_tax_amount);

            $discount = $vendorLines->sum(fn ($line) => (float) $line['item']->base_discount_amount);

            $shipping = round((float) $order->base_shipping_amount * $subTotal / $orderSubTotal, 4);

            $subOrder = $this->subOrderRepository->create([
                'order_id' => $order->id,
                'vendor_id' => $vendorId,
                'increment_id' => $order->increment_id.'-'.chr(65 + $sequence++),
                'status' => SubOrderStatus::AWAITING,
                'customer_id' => $order->customer_id,
                'customer_email' => $order->customer_email,
                'customer_name' => trim($order->customer_first_name.' '.$order->customer_last_name),
                'base_sub_total' => $subTotal,
                'base_tax_amount' => $tax,
                'base_discount_amount' => $discount,
                'base_shipping_amount' => $shipping,
                'base_grand_total' => $subTotal + $tax - $discount + $shipping,
                'accept_by' => now()->addHours($this->settings->acceptWithinHours()),
            ]);

            foreach ($vendorLines as $line) {
                $subOrder->items()->create([
                    'order_item_id' => $line['item']->id,
                    'vendor_product_id' => $line['listing']->id,
                    'sku' => $line['listing']->sku,
                    'name' => $line['item']->name,
                    'qty' => (int) $line['item']->qty_ordered,
                    'base_price' => $line['item']->base_price,
                    'base_total' => $line['item']->base_total,
                    'base_tax_amount' => $line['item']->base_tax_amount,
                ]);

                $this->stockLedger->reconcile($line['listing']);
            }

            Event::dispatch('marketplace.sub_order.create.after', $subOrder);

            if ($vendorLines->every(fn ($line) => $line['listing']->isFromQuote())) {
                $this->subOrderManager->accept($subOrder->fresh());

                foreach ($vendorLines as $line) {
                    $this->rfqService->markOrdered($line['listing']->fresh(), $order->id);
                }

                continue;
            }

            $this->notifier->vendor($subOrder->vendor, 'new-order', [
                'number' => $subOrder->increment_id,
                'hours' => $this->settings->acceptWithinHours(),
            ]);
        }
    }
}
