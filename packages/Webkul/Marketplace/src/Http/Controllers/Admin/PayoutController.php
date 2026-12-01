<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Webkul\Marketplace\Enums\PayoutStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\PayoutRepository;
use Webkul\Marketplace\Repositories\SettlementLineRepository;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\SettlementService;

class PayoutController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected PayoutRepository $payoutRepository,
        protected SettlementLineRepository $settlementLineRepository,
        protected SubOrderRepository $subOrderRepository,
        protected VendorRepository $vendorRepository,
        protected SettlementService $settlementService,
    ) {}

    /**
     * List payouts by status with what is waiting for the next cycle and refunds still to issue.
     */
    public function index(Request $request): View
    {
        $status = PayoutStatus::tryFrom((string) $request->query('status', PayoutStatus::IN_CYCLE->value))?->value;

        return view('marketplace::admin.payouts.index', [
            'status' => $status,
            'summary' => $this->payoutRepository->statusSummary(),
            'payouts' => $this->payoutRepository->paginateFiltered(null, $status),
            'unsettled' => $this->settlementLineRepository->unsettled(),
            'refundsDue' => $this->subOrderRepository->refundsDue(),
            'vendors' => $this->vendorRepository->orderBy('company_name')->all(['id', 'company_name']),
        ]);
    }

    /**
     * Show a payout with its lines and bank details.
     */
    public function view(int $id): View
    {
        return view('marketplace::admin.payouts.view', [
            'payout' => $this->payoutRepository->with(['vendor.bankAccount', 'lines.subOrder', 'releasedBy', 'paidBy'])->findOrFail($id),
        ]);
    }

    /**
     * Mark eligible sub-orders and create this cycle's payouts now.
     */
    public function runCycle(): RedirectResponse
    {
        $this->settlementService->markEligible();

        $payouts = $this->settlementService->runCycle();

        return redirect()->route('admin.marketplace.payouts.index')
            ->with('success', trans('marketplace::app.settlements.flash.cycle', ['count' => count($payouts)]));
    }

    /**
     * Release the payout for bank transfer.
     */
    public function release(int $id): RedirectResponse
    {
        return $this->attempt(
            fn () => $this->settlementService->release($this->payoutRepository->findOrFail($id), auth()->guard('admin')->id()),
            'marketplace::app.settlements.flash.released'
        );
    }

    /**
     * Record the bank transfer's UTR and mark the payout paid.
     */
    public function markPaid(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['utr_number' => ['required', 'string', 'regex:/^[A-Za-z0-9]{12,22}$/']]);

        return $this->attempt(
            fn () => $this->settlementService->markPaid($this->payoutRepository->findOrFail($id), strtoupper($data['utr_number']), auth()->guard('admin')->id()),
            'marketplace::app.settlements.flash.paid'
        );
    }

    /**
     * Put the payout on hold with a reason.
     */
    public function hold(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        return $this->attempt(
            fn () => $this->settlementService->hold($this->payoutRepository->findOrFail($id), $data['reason']),
            'marketplace::app.settlements.flash.held'
        );
    }

    /**
     * Take the payout off hold.
     */
    public function resume(int $id): RedirectResponse
    {
        return $this->attempt(fn () => $this->settlementService->resume($this->payoutRepository->findOrFail($id)), 'marketplace::app.settlements.flash.resumed');
    }

    /**
     * Add a manual credit or debit to the vendor's next payout.
     */
    public function storeAdjustment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'exists:marketplace_vendors,id'],
            'amount' => ['required', 'numeric', 'not_in:0', 'between:-10000000,10000000'],
            'description' => ['required', 'string', 'max:191'],
        ]);

        $this->settlementService->addAdjustment(
            $this->vendorRepository->findOrFail($data['vendor_id']),
            (float) $data['amount'],
            $data['description'],
            auth()->guard('admin')->id()
        );

        return back()->with('success', trans('marketplace::app.settlements.flash.adjustment'));
    }
}
