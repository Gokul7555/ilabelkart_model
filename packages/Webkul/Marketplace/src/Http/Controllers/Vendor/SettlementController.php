<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Webkul\Marketplace\Enums\PayoutStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\Payout;
use Webkul\Marketplace\Repositories\PayoutRepository;
use Webkul\Marketplace\Repositories\SettlementLineRepository;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\MarketplaceSettings;

class SettlementController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected PayoutRepository $payoutRepository,
        protected SettlementLineRepository $settlementLineRepository,
        protected SubOrderRepository $subOrderRepository,
        protected MarketplaceSettings $settings,
    ) {}

    /**
     * Show money in the return window, eligible for the next payout, in payouts and paid.
     */
    public function index(Request $request): View
    {
        $vendor = $this->vendor();

        $status = PayoutStatus::tryFrom((string) $request->query('status'))?->value;

        return view('marketplace::vendor.settlements.index', [
            'vendor' => $vendor,
            'status' => $status,
            'summary' => $this->payoutRepository->statusSummary($vendor->id),
            'paidThisMonth' => $this->payoutRepository->paidSince($vendor->id, now()->startOfMonth()),
            'inWindow' => $this->subOrderRepository->inReturnWindow($vendor->id, now()->subDays($this->settings->returnWindowDays())),
            'eligible' => $this->settlementLineRepository->unsettled($vendor->id),
            'payouts' => $this->payoutRepository->paginateFiltered($vendor->id, $status),
            'returnWindowDays' => $this->settings->returnWindowDays(),
        ]);
    }

    /**
     * Show one payout with its lines.
     */
    public function show(int $id): View
    {
        return view('marketplace::vendor.settlements.show', ['payout' => $this->findOwn($id)]);
    }

    /**
     * Download the payout statement as CSV.
     */
    public function statement(int $id): StreamedResponse
    {
        $payout = $this->findOwn($id);

        return response()->streamDownload(function () use ($payout) {
            $out = fopen('php://output', 'w');

            fputcsv($out, ['Reference', 'Line', 'Eligible', 'Gross', 'Commission %', 'Commission', 'TDS %', 'TDS', 'Net'], escape: '');

            foreach ($payout->lines as $line) {
                fputcsv($out, [
                    $payout->reference,
                    $line->description,
                    $line->eligible_at->toDateString(),
                    $line->gross_amount,
                    $line->commission_rate,
                    $line->commission_amount,
                    $line->tds_rate,
                    $line->tds_amount,
                    $line->net_amount,
                ], escape: '');
            }

            fputcsv($out, [$payout->reference, 'Total', '', $payout->gross_amount, '', $payout->commission_amount, '', $payout->tds_amount, $payout->net_amount], escape: '');

            fclose($out);
        }, $payout->reference.'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Find a payout of the signed-in vendor or fail with a 404.
     */
    protected function findOwn(int $id): Payout
    {
        return $this->payoutRepository->with('lines.subOrder')->findOneWhere([
            'id' => $id,
            'vendor_id' => $this->vendor()->id,
        ]) ?? abort(404);
    }
}
