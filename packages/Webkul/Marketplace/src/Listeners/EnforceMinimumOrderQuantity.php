<?php

namespace Webkul\Marketplace\Listeners;

use Webkul\Checkout\Facades\Cart;
use Webkul\Checkout\Models\CartItem;
use Webkul\Marketplace\Repositories\VendorProductRepository;

class EnforceMinimumOrderQuantity
{
    /**
     * Create a new listener instance.
     */
    public function __construct(protected VendorProductRepository $vendorProductRepository) {}

    /**
     * Refuse to add fewer pieces than the vendor's MOQ, counting what is already in the cart.
     *
     * @throws \Exception
     */
    public function beforeAdd(int $productId): void
    {
        $inCart = Cart::getCart()?->items->where('product_id', $productId)->sum('quantity') ?? 0;

        $this->guardQuoteProduct($productId);

        $this->check($productId, $inCart + max(1, (int) request()->input('quantity', 1)));
    }

    /**
     * Refuse to lower a cart line below the vendor's MOQ.
     *
     * @throws \Exception
     */
    public function beforeUpdate(CartItem $item): void
    {
        $this->check($item->product_id, (int) $item->quantity);
    }

    /**
     * Refuse a product made from a quote to anyone but the buyer who accepted the quote.
     *
     * @throws \Exception
     */
    protected function guardQuoteProduct(int $productId): void
    {
        $listing = $this->vendorProductRepository->with('rfqQuote.rfq')->findOneByField('product_id', $productId);

        if (
            $listing?->isFromQuote()
            && $listing->rfqQuote?->rfq?->customer_id !== auth()->guard('customer')->id()
        ) {
            throw new \Exception(trans('marketplace::app.rfq.errors.not-your-quote'));
        }
    }

    /**
     * Throw when the quantity is below the MOQ of a marketplace product.
     *
     * @throws \Exception
     */
    protected function check(int $productId, int $quantity): void
    {
        $listing = $this->vendorProductRepository->findOneByField('product_id', $productId);

        if (
            $listing
            && $quantity < $listing->moq
        ) {
            throw new \Exception(trans('marketplace::app.shop.below-moq', ['moq' => number_format($listing->moq)]));
        }
    }
}
