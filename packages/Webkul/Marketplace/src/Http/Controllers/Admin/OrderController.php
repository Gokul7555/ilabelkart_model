<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\RefundService;
use Webkul\Marketplace\Services\SubOrderManager;

class OrderController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected VendorRepository $vendorRepository,
        protected SubOrderManager $subOrderManager,
        protected RefundService $refundService,
    ) {}

    /**
     * Monitor every sub-order, filterable by status, late, vendor and order number.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status') === SubOrderRepository::FILTER_LATE
            ? SubOrderRepository::FILTER_LATE
            : SubOrderStatus::tryFrom((string) $request->query('status'))?->value;

        $vendorId = $request->integer('vendor_id') ?: null;

        return view('marketplace::admin.orders.index', [
            'status' => $status,
            'vendorId' => $vendorId,
            'vendors' => $this->vendorRepository->orderBy('company_name')->all(['id', 'company_name']),
            'counts' => $this->subOrderRepository->statusCounts($vendorId),
            'subOrders' => $this->subOrderRepository->paginateFiltered($vendorId, $status, $request->query('search')),
        ]);
    }

    /**
     * Show a sub-order with the admin's interventions.
     */
    public function view(int $id): View
    {
        return view('marketplace::admin.orders.view', [
            'subOrder' => $this->subOrderRepository->with(['vendor.owner', 'items.vendorProduct', 'order.addresses'])->findOrFail($id),
        ]);
    }

    /**
     * Cancel the sub-order on the buyer's or the team's behalf; accepted stock goes back.
     */
    public function cancel(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->cancel($this->subOrderRepository->findOrFail($id), 'admin'), 'marketplace::app.orders.flash.cancelled');
    }

    /**
     * Decline the buyer's cancellation request.
     */
    public function declineCancellation(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->declineCancellation($this->subOrderRepository->findOrFail($id)), 'marketplace::app.orders.flash.cancel-declined');
    }

    /**
     * Record delivery on the courier's confirmation.
     */
    public function markDelivered(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->markDelivered($this->subOrderRepository->findOrFail($id)), 'marketplace::app.orders.flash.delivered');
    }

    /**
     * Refund the buyer for a rejected or cancelled sub-order they had paid for.
     */
    public function refund(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->refundService->issue($this->subOrderRepository->findOrFail($id)), 'marketplace::app.settlements.flash.refunded');
    }

    /**
     * Download the vendor's GST invoice.
     */
    public function invoice(int $id): StreamedResponse
    {
        $subOrder = $this->subOrderRepository->findOrFail($id);

        abort_unless($subOrder->invoice_path, 404);

        return Storage::disk('local')->download($subOrder->invoice_path, $subOrder->increment_id.'-invoice.'.pathinfo($subOrder->invoice_path, PATHINFO_EXTENSION));
    }
}
