<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\SubOrderManager;

class OrderController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected SubOrderManager $subOrderManager,
    ) {}

    /**
     * List the vendor's sub-orders by status, or the late ones.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status') === SubOrderRepository::FILTER_LATE
            ? SubOrderRepository::FILTER_LATE
            : SubOrderStatus::tryFrom((string) $request->query('status'))?->value;

        return view('marketplace::vendor.orders.index', [
            'status' => $status,
            'counts' => $this->subOrderRepository->statusCounts($this->vendor()->id),
            'subOrders' => $this->subOrderRepository->paginateFiltered($this->vendor()->id, $status, $request->query('search')),
        ]);
    }

    /**
     * Show a sub-order with the buyer's shipping details and the next actions.
     */
    public function show(int $id): View
    {
        return view('marketplace::vendor.orders.show', ['subOrder' => $this->findOwn($id)]);
    }

    /**
     * Accept the sub-order.
     */
    public function accept(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->accept($this->findOwn($id)), 'marketplace::app.orders.flash.accepted');
    }

    /**
     * Reject the sub-order with a reason; the buyer is refunded.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::in(config('marketplace.orders.rejection_reasons'))],
            'note' => ['required_if:reason,other', 'nullable', 'string', 'max:500'],
        ]);

        return $this->attempt(
            fn () => $this->subOrderManager->reject($this->findOwn($id), $data['reason'], $data['note'] ?? null, 'vendor'),
            'marketplace::app.orders.flash.rejected'
        );
    }

    /**
     * Mark the sub-order as in production.
     */
    public function startProduction(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->startProduction($this->findOwn($id)), 'marketplace::app.orders.flash.in-production');
    }

    /**
     * Dispatch the sub-order with courier, AWB, packages and invoice.
     */
    public function dispatchOrder(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['required', 'string', 'max:100'],
            'awb_number' => ['required', 'string', 'max:100'],
            'packages' => ['required', 'integer', 'min:1', 'max:10000'],
            'invoice_number' => ['required', 'string', 'max:100'],
            'invoice' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        return $this->attempt(
            fn () => $this->subOrderManager->dispatch($this->findOwn($id), collect($data)->except('invoice')->all(), $request->file('invoice')),
            'marketplace::app.orders.flash.dispatched'
        );
    }

    /**
     * Approve the buyer's cancellation request; the stock goes back.
     */
    public function approveCancellation(int $id): RedirectResponse
    {
        $subOrder = $this->findOwn($id);

        if (! $subOrder->hasOpenCancelRequest()) {
            return back()->with('error', trans('marketplace::app.orders.errors.no-request'));
        }

        return $this->attempt(fn () => $this->subOrderManager->cancel($subOrder, 'vendor'), 'marketplace::app.orders.flash.cancelled');
    }

    /**
     * Decline the buyer's cancellation request.
     */
    public function declineCancellation(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->declineCancellation($this->findOwn($id)), 'marketplace::app.orders.flash.cancel-declined');
    }

    /**
     * Download the GST invoice uploaded at dispatch.
     */
    public function invoice(int $id): StreamedResponse
    {
        $subOrder = $this->findOwn($id);

        abort_unless($subOrder->invoice_path, 404);

        return Storage::disk('local')->download($subOrder->invoice_path, $subOrder->increment_id.'-invoice.'.pathinfo($subOrder->invoice_path, PATHINFO_EXTENSION));
    }

    /**
     * Find a sub-order of the signed-in vendor or fail with a 404.
     */
    protected function findOwn(int $id): SubOrder
    {
        return $this->subOrderRepository->with(['items.vendorProduct', 'order.addresses'])
            ->findOneWhere(['id' => $id, 'vendor_id' => $this->vendor()->id]) ?? abort(404);
    }
}
