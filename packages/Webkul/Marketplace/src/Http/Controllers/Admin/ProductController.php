<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorProductRepository;
use Webkul\Marketplace\Services\CertificateGate;
use Webkul\Marketplace\Services\Notifier;
use Webkul\Marketplace\Services\ProductPublisher;

class ProductController extends Controller
{
    /**
     * The decisions an admin can take on a pending product, mapped to the resulting status.
     */
    public const DECISIONS = [
        'approve' => ProductStatus::LIVE,
        'revision' => ProductStatus::REVISION,
        'reject' => ProductStatus::REJECTED,
    ];

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected VendorProductRepository $vendorProductRepository,
        protected ProductPublisher $productPublisher,
        protected CertificateGate $certificateGate,
        protected Notifier $notifier,
    ) {}

    /**
     * List products by status, the pending queue first.
     */
    public function index(Request $request): View
    {
        $status = ProductStatus::tryFrom((string) $request->query('status', ProductStatus::PENDING->value))?->value;

        return view('marketplace::admin.products.index', [
            'status' => $status,
            'counts' => $this->vendorProductRepository->statusCounts(),
            'products' => $this->vendorProductRepository->paginateFiltered(null, $status, $request->query('search')),
        ]);
    }

    /**
     * Show a product's photos and specification for review.
     */
    public function view(int $id): View
    {
        $listing = $this->vendorProductRepository->with(['vendor', 'category', 'reviewer'])->findOrFail($id);

        return view('marketplace::admin.products.view', [
            'product' => $listing,
            'certificateSatisfied' => $this->certificateGate->isSatisfied($listing),
        ]);
    }

    /**
     * Approve, send back for revision or reject a pending product.
     */
    public function decide(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(array_keys(self::DECISIONS))],
            'note' => ['required_unless:decision,approve', 'nullable', 'string', 'max:1000'],
        ]);

        $listing = $this->vendorProductRepository->with('vendor')->findOrFail($id);

        if ($listing->status !== ProductStatus::PENDING) {
            return back()->with('error', trans('marketplace::app.admin.products.view.not-pending'));
        }

        if (
            $data['decision'] === 'approve'
            && ! $listing->vendor->status->canSell()
        ) {
            return back()->with('error', trans('marketplace::app.admin.products.view.vendor-inactive'));
        }

        Event::dispatch('marketplace.product.decide.before', [$listing, $data['decision']]);

        DB::transaction(function () use ($listing, $data) {
            $listing->update([
                'status' => self::DECISIONS[$data['decision']],
                'review_note' => $data['note'] ?? null,
                'reviewed_at' => now(),
                'reviewed_by' => auth()->guard('admin')->id(),
            ]);

            if ($data['decision'] === 'approve') {
                $listing->update(['is_hidden' => ! $this->certificateGate->isSatisfied($listing)]);

                $this->productPublisher->publish($listing);
            }
        });

        Event::dispatch('marketplace.product.decide.after', [$listing, $data['decision']]);

        $this->notifier->vendor($listing->vendor, 'product-'.$data['decision'], ['product' => $listing->name], $data['note'] ?? null);

        return redirect()->route('admin.marketplace.products.view', $listing->id)
            ->with('success', trans('marketplace::app.admin.products.view.decided-'.$data['decision']));
    }
}
