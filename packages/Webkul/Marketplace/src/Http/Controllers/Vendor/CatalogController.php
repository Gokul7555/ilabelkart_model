<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Http\Requests\VendorProductRequest;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Repositories\VendorProductRepository;
use Webkul\Marketplace\Services\Notifier;
use Webkul\Marketplace\Services\ProductPublisher;

class CatalogController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected VendorProductRepository $vendorProductRepository,
        protected CategoryRepository $categoryRepository,
        protected ProductPublisher $productPublisher,
        protected Notifier $notifier,
    ) {}

    /**
     * List the vendor's products by status.
     */
    public function index(Request $request): View
    {
        $status = ProductStatus::tryFrom((string) $request->query('status'))?->value;

        return view('marketplace::vendor.catalog.index', [
            'status' => $status,
            'counts' => $this->vendorProductRepository->statusCounts($this->vendor()->id),
            'products' => $this->vendorProductRepository->paginateFiltered($this->vendor()->id, $status, $request->query('search')),
        ]);
    }

    /**
     * Show the new product form.
     */
    public function create(): View
    {
        return view('marketplace::vendor.catalog.form', [
            'product' => null,
            'categories' => $this->categories(),
        ]);
    }

    /**
     * Save a new product as a draft or submit it for approval.
     */
    public function store(VendorProductRequest $request): RedirectResponse
    {
        $listing = $this->vendorProductRepository->create(array_merge($this->attributes($request), [
            'vendor_id' => $this->vendor()->id,
            'stock' => $request->integer('stock'),
            'status' => ProductStatus::DRAFT,
        ]));

        $this->savePhotos($request, $listing);

        return $this->afterSave($request, $listing);
    }

    /**
     * Show a product with its review history.
     */
    public function show(int $id): View
    {
        return view('marketplace::vendor.catalog.show', ['product' => $this->findOwn($id)]);
    }

    /**
     * Show the edit form; a product under review cannot be edited.
     */
    public function edit(int $id): View|RedirectResponse
    {
        $listing = $this->findOwn($id);

        if (! $listing->status->isEditable()) {
            return redirect()->route('vendor.catalog.show', $id)->with('error', trans('marketplace::app.vendor.catalog.locked'));
        }

        return view('marketplace::vendor.catalog.form', [
            'product' => $listing,
            'categories' => $this->categories(),
        ]);
    }

    /**
     * Save changes; a published product's changes must go back through approval.
     */
    public function update(VendorProductRequest $request, int $id): RedirectResponse
    {
        $listing = $this->findOwn($id);

        if (! $listing->status->isEditable()) {
            return redirect()->route('vendor.catalog.show', $id)->with('error', trans('marketplace::app.vendor.catalog.locked'));
        }

        if (
            $listing->isPublished()
            && $request->input('action') === 'draft'
        ) {
            return back()->withInput()->with('error', trans('marketplace::app.vendor.catalog.published-needs-submit'));
        }

        $attributes = $this->attributes($request);

        if (! $listing->isPublished()) {
            $attributes['stock'] = $request->integer('stock');
        }

        $listing->update($attributes);

        $this->savePhotos($request, $listing);

        return $this->afterSave($request, $listing);
    }

    /**
     * Hide a live product from buyers.
     */
    public function pause(int $id): RedirectResponse
    {
        return $this->toggle($id, ProductStatus::LIVE, ProductStatus::PAUSED, 'paused');
    }

    /**
     * Show a paused product to buyers again.
     */
    public function resume(int $id): RedirectResponse
    {
        return $this->toggle($id, ProductStatus::PAUSED, ProductStatus::LIVE, 'resumed');
    }

    /**
     * Set the stock to a new quantity and push it to the storefront.
     */
    public function restock(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'reorder_level' => ['nullable', 'integer', 'min:0'],
        ]);

        $listing = $this->findOwn($id);

        $listing->stock = $data['stock'];

        $listing->reorder_level = filled($data['reorder_level'] ?? null) ? (int) $data['reorder_level'] : $listing->reorder_level;

        if (! $listing->isLowStock()) {
            $listing->low_stock_notified_at = null;
        }

        $listing->save();

        $this->productPublisher->syncStock($listing);

        return back()->with('success', trans('marketplace::app.vendor.catalog.restocked'));
    }

    /**
     * Delete a product that never went live.
     */
    public function destroy(int $id): RedirectResponse
    {
        $listing = $this->findOwn($id);

        if ($listing->isPublished()) {
            return back()->with('error', trans('marketplace::app.vendor.catalog.cannot-delete'));
        }

        Storage::disk('public')->delete($listing->photos ?? []);

        $this->vendorProductRepository->delete($listing->id);

        return redirect()->route('vendor.catalog.index')->with('success', trans('marketplace::app.vendor.catalog.deleted'));
    }

    /**
     * The listing attributes taken from the form.
     */
    protected function attributes(VendorProductRequest $request): array
    {
        $tiers = collect($request->input('tiers'))
            ->map(fn ($tier) => ['qty' => (int) $tier['qty'], 'price' => round((float) $tier['price'], 4)])
            ->sortBy('qty')
            ->values()
            ->all();

        return array_merge($request->only([
            'name',
            'sku',
            'category_id',
            'label_type',
            'material',
            'size',
            'finish',
            'description',
            'moq',
            'reorder_level',
            'lead_time_days',
            'required_certificate',
        ]), ['price_tiers' => $tiers]);
    }

    /**
     * Remove the photos the vendor unticked and store the new uploads.
     */
    protected function savePhotos(VendorProductRequest $request, VendorProduct $listing): void
    {
        $remove = (array) $request->input('remove_photos', []);

        $photos = array_values(array_diff($listing->photos ?? [], $remove));

        Storage::disk('public')->delete(array_intersect($listing->photos ?? [], $remove));

        foreach ($request->file('photos', []) as $file) {
            if (count($photos) >= VendorProductRequest::MAX_PHOTOS) {
                break;
            }

            $photos[] = $file->store("marketplace/vendors/{$listing->vendor_id}/products/{$listing->id}", 'public');
        }

        $listing->update(['photos' => $photos]);
    }

    /**
     * Move the listing to pending when submitted and redirect.
     */
    protected function afterSave(VendorProductRequest $request, VendorProduct $listing): RedirectResponse
    {
        if ($request->input('action') !== 'submit') {
            return redirect()->route('vendor.catalog.show', $listing->id)
                ->with('success', trans('marketplace::app.vendor.catalog.draft-saved'));
        }

        if (empty($listing->photos)) {
            return redirect()->route('vendor.catalog.edit', $listing->id)
                ->with('error', trans('marketplace::app.vendor.catalog.errors.photo-required'));
        }

        Event::dispatch('marketplace.product.submit.before', $listing);

        $listing->update([
            'status' => ProductStatus::PENDING,
            'submitted_at' => now(),
        ]);

        Event::dispatch('marketplace.product.submit.after', $listing);

        $this->notifier->admin($listing->vendor, 'product-submitted', ['product' => $listing->name]);

        return redirect()->route('vendor.catalog.show', $listing->id)
            ->with('success', trans('marketplace::app.vendor.catalog.submitted'));
    }

    /**
     * Move a product between live and paused.
     */
    protected function toggle(int $id, ProductStatus $from, ProductStatus $to, string $message): RedirectResponse
    {
        $listing = $this->findOwn($id);

        if ($listing->status !== $from) {
            return back()->with('error', trans('marketplace::app.vendor.catalog.invalid-transition'));
        }

        $listing->update(['status' => $to]);

        $this->productPublisher->syncVisibility($listing);

        return back()->with('success', trans('marketplace::app.vendor.catalog.'.$message));
    }

    /**
     * Find a product of the signed-in vendor or fail with a 404.
     */
    protected function findOwn(int $id): VendorProduct
    {
        return $this->vendorProductRepository->findOneWhere([
            'id' => $id,
            'vendor_id' => $this->vendor()->id,
            'source' => VendorProduct::SOURCE_CATALOG,
        ]) ?? abort(404);
    }

    /**
     * Storefront categories as id/name pairs, indented by depth.
     *
     * @return array<int, string>
     */
    protected function categories(): array
    {
        $options = [];

        $walk = function ($nodes, int $depth) use (&$walk, &$options) {
            foreach ($nodes as $node) {
                $options[$node->id] = str_repeat('— ', $depth).$node->name;

                $walk($node->children, $depth + 1);
            }
        };

        $walk($this->categoryRepository->getCategoryTree(), 0);

        return $options;
    }
}
