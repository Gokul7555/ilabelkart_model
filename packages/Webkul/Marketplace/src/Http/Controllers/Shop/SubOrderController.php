<?php

namespace Webkul\Marketplace\Http\Controllers\Shop;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\SubOrderManager;

class SubOrderController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected SubOrderRepository $subOrderRepository,
        protected SubOrderManager $subOrderManager,
    ) {}

    /**
     * Cancel a sub-order the vendor has not accepted yet, for a full refund.
     */
    public function cancel(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->cancel($this->findOwn($id), 'buyer'), 'marketplace::app.orders.flash.cancelled');
    }

    /**
     * Ask the vendor to cancel an accepted sub-order.
     */
    public function requestCancellation(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        return $this->attempt(fn () => $this->subOrderManager->requestCancellation($this->findOwn($id), $data['reason']), 'marketplace::app.orders.flash.cancel-requested');
    }

    /**
     * Confirm the sub-order arrived.
     */
    public function confirmDelivery(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->subOrderManager->markDelivered($this->findOwn($id)), 'marketplace::app.orders.flash.delivered');
    }

    /**
     * Download the vendor's GST invoice for the sub-order.
     */
    public function invoice(int $id): StreamedResponse
    {
        $subOrder = $this->findOwn($id);

        abort_unless($subOrder->invoice_path, 404);

        return Storage::disk('local')->download($subOrder->invoice_path, $subOrder->increment_id.'-invoice.'.pathinfo($subOrder->invoice_path, PATHINFO_EXTENSION));
    }

    /**
     * Find a sub-order of the signed-in customer or fail with a 404.
     */
    protected function findOwn(int $id): SubOrder
    {
        return $this->subOrderRepository->findOneWhere([
            'id' => $id,
            'customer_id' => auth()->guard('customer')->id(),
        ]) ?? abort(404);
    }
}
