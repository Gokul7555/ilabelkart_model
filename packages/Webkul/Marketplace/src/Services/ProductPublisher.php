<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Webkul\Attribute\Repositories\AttributeFamilyRepository;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Product\Repositories\ProductInventoryRepository;
use Webkul\Product\Repositories\ProductRepository;

class ProductPublisher
{
    /**
     * The shipping weight in kg given to label products, which are sold per piece.
     */
    public const DEFAULT_WEIGHT = '0.001';

    /**
     * Create a new service instance.
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductInventoryRepository $productInventoryRepository,
        protected AttributeFamilyRepository $attributeFamilyRepository,
    ) {}

    /**
     * Create or refresh the storefront product from the approved listing.
     */
    public function publish(VendorProduct $listing): void
    {
        if (! $listing->product_id) {
            Event::dispatch('catalog.product.create.before');

            $product = $this->productRepository->create([
                'type' => 'simple',
                'attribute_family_id' => $this->attributeFamilyRepository->findOneByField('code', 'default')->id,
                'sku' => $this->storefrontSku($listing),
            ]);

            Event::dispatch('catalog.product.create.after', $product);

            $listing->update(['product_id' => $product->id, 'published_at' => now()]);
        }

        Event::dispatch('catalog.product.update.before', $listing->product_id);

        $product = $this->productRepository->update($this->productData($listing), $listing->product_id);

        Event::dispatch('catalog.product.update.after', $product);
    }

    /**
     * Show or hide the storefront product to match the listing's paused and hidden state.
     */
    public function syncVisibility(VendorProduct $listing): void
    {
        if (! $listing->product_id) {
            return;
        }

        Event::dispatch('catalog.product.update.before', $listing->product_id);

        $product = $this->productRepository->update(array_merge($this->scope(), [
            'status' => $this->isVisible($listing) ? 1 : 0,
        ]), $listing->product_id, ['status']);

        Event::dispatch('catalog.product.update.after', $product);
    }

    /**
     * Push the listing's stock to the storefront inventory.
     */
    public function syncStock(VendorProduct $listing): void
    {
        if (! $listing->product_id) {
            return;
        }

        $product = $this->productRepository->find($listing->product_id);

        $this->productInventoryRepository->saveInventories([
            'inventories' => [$this->inventorySourceId() => $listing->stock],
            'vendor_id' => $listing->vendor_id,
        ], $product);

        Event::dispatch('catalog.product.update.after', $product);
    }

    /**
     * Whether buyers should see the storefront product.
     */
    public function isVisible(VendorProduct $listing): bool
    {
        return $listing->status !== ProductStatus::PAUSED
            && ! $listing->is_hidden;
    }

    /**
     * Build the attribute, inventory, image and tier-price payload for the storefront product.
     */
    protected function productData(VendorProduct $listing): array
    {
        $tiers = $listing->tiers();

        $summary = collect([
            trans('marketplace::app.label-types.'.$listing->label_type),
            trans('marketplace::app.materials.'.$listing->material),
            $listing->size,
            $listing->finish ? trans('marketplace::app.finishes.'.$listing->finish) : null,
            trans('marketplace::app.vendor.catalog.moq-summary', ['qty' => number_format($listing->moq)]),
        ])->filter()->implode(' · ');

        $existingTierIds = $this->productRepository->find($listing->product_id)
            ->customer_group_prices()
            ->whereNull('customer_group_id')
            ->pluck('id', 'qty');

        $groupPrices = [];

        foreach (array_slice($tiers, 1) as $index => $tier) {
            $groupPrices[$existingTierIds[$tier['qty']] ?? 'price_'.$index] = [
                'qty' => $tier['qty'],
                'value_type' => 'fixed',
                'value' => $tier['price'],
                'customer_group_id' => '',
            ];
        }

        return array_merge($this->scope(), [
            'sku' => $this->storefrontSku($listing),
            'name' => $listing->name,
            'url_key' => Str::slug($listing->name).'-'.$listing->id,
            'short_description' => e($summary),
            'description' => nl2br(e($listing->description ?: $summary)),
            'price' => $listing->basePrice(),
            'weight' => self::DEFAULT_WEIGHT,
            'status' => $this->isVisible($listing) ? 1 : 0,
            'visible_individually' => $listing->isFromQuote() ? 0 : 1,
            'guest_checkout' => 0,
            'manage_stock' => 1,
            'new' => 0,
            'featured' => 0,
            'channels' => [core()->getDefaultChannel()->id],
            'categories' => array_filter([$listing->category_id]),
            'inventories' => [$this->inventorySourceId() => $listing->stock],
            'vendor_id' => $listing->vendor_id,
            'images' => ['files' => $this->photoFiles($listing)],
            'customer_group_prices' => $groupPrices,
        ]);
    }

    /**
     * The channel and locale the attribute values are saved for.
     */
    protected function scope(): array
    {
        return [
            'channel' => core()->getDefaultChannel()->code,
            'locale' => core()->getDefaultChannel()->default_locale->code ?? config('app.locale'),
        ];
    }

    /**
     * The storefront SKU, prefixed with the vendor id so vendors cannot collide.
     */
    protected function storefrontSku(VendorProduct $listing): string
    {
        return 'v'.$listing->vendor_id.'-'.Str::slug($listing->sku);
    }

    /**
     * The first inventory source of the default channel.
     */
    protected function inventorySourceId(): int
    {
        return core()->getDefaultChannel()->inventory_sources->first()->id;
    }

    /**
     * The listing photos as uploaded files the product media repository can copy.
     *
     * @return array<string, UploadedFile>
     */
    protected function photoFiles(VendorProduct $listing): array
    {
        $files = [];

        foreach ($listing->photos ?? [] as $index => $path) {
            if (! Storage::disk('public')->exists($path)) {
                continue;
            }

            $files['image_'.$index] = new UploadedFile(Storage::disk('public')->path($path), basename($path), null, null, true);
        }

        return $files;
    }
}
