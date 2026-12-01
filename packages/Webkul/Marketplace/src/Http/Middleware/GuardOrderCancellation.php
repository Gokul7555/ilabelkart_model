<?php

namespace Webkul\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Repositories\SubOrderRepository;

class GuardOrderCancellation
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(protected SubOrderRepository $subOrderRepository) {}

    /**
     * Stop a buyer cancelling a whole order once any vendor has accepted part of it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $committed = $this->subOrderRepository
            ->findByField('order_id', (int) $request->route('id'))
            ->contains(fn ($subOrder) => ! in_array($subOrder->status, [
                SubOrderStatus::AWAITING,
                SubOrderStatus::REJECTED,
                SubOrderStatus::CANCELLED,
            ], true));

        if ($committed) {
            return back()->with('error', trans('marketplace::app.orders.errors.already-accepted'));
        }

        return $next($request);
    }
}
