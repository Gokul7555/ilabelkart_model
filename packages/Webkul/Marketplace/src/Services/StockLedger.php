<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Repositories\SubOrderItemRepository;
use Webkul\Product\Repositories\ProductInventoryRepository;

class StockLedger
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected ProductInventoryRepository $productInventoryRepository,
        protected SubOrderItemRepository $subOrderItemRepository,
    ) {}

    /**
     * Set the storefront stock to the listing's stock and the reservation to what awaiting sub-orders hold.
     *
     * Recomputing both numbers, instead of adding and subtracting, keeps them right whatever Bagisto's own
     * invoice, shipment and cancel handling did to the reservation in between.
     */
    public function reconcile(VendorProduct $listing): void
    {
        $product = $listing->product;

        if (! $product) {
            return;
        }

        $channel = core()->getDefaultChannel();

        $this->productInventoryRepository->saveInventories([
            'inventories' => [$channel->inventory_sources->first()->id => $listing->stock],
            'vendor_id' => $listing->vendor_id,
        ], $product);

        $product->ordered_inventories()->updateOrCreate(
            ['channel_id' => $channel->id],
            ['qty' => $this->subOrderItemRepository->awaitingQtyForListing($listing->id)]
        );

        Event::dispatch('catalog.product.update.after', $product);
    }

    /**
     * Take the quantity out of the listing's stock, never below zero.
     */
    public function deduct(VendorProduct $listing, int $qty): void
    {
        $listing->update(['stock' => max(0, $listing->stock - $qty)]);
    }

    /**
     * Put the quantity back into the listing's stock.
     */
    public function restore(VendorProduct $listing, int $qty): void
    {
        $listing->update(['stock' => $listing->stock + $qty, 'low_stock_notified_at' => null]);
    }
}
