<?php

namespace Webkul\Marketplace\Services;

use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Repositories\ComplaintRepository;
use Webkul\Marketplace\Repositories\SubOrderRepository;

class DashboardService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected OnboardingService $onboardingService,
        protected SubOrderRepository $subOrderRepository,
        protected ComplaintRepository $complaintRepository,
    ) {}

    /**
     * The headline counters shown on the vendor dashboard.
     *
     * @return array<string, int>
     */
    public function stats(Vendor $vendor): array
    {
        $vendor->loadMissing(['documents', 'bankAccount', 'certificates', 'products']);

        $warningDays = config('marketplace.certificate_expiry_warning_days');

        $pendingItems = $vendor->documents->where('status', ReviewStatus::PENDING)->count()
            + $vendor->certificates->where('status', ReviewStatus::PENDING)->count()
            + ($vendor->bankAccount?->status === ReviewStatus::PENDING ? 1 : 0)
            + $vendor->products->where('source', 'catalog')->where('status', ProductStatus::PENDING)->count();

        $orderCounts = $this->subOrderRepository->statusCounts($vendor->id);

        return [
            'expiring_certificates' => $vendor->certificates
                ->filter(fn ($certificate) => $certificate->expiresWithin($warningDays))
                ->count(),
            'awaiting_approval' => $pendingItems,
            'low_stock' => $this->lowStock($vendor)->count(),
            'catalog_live' => $vendor->products->where('source', 'catalog')->where('status', ProductStatus::LIVE)->count(),
            'catalog_pending' => $vendor->products->where('source', 'catalog')->where('status', ProductStatus::PENDING)->count(),
            'new_orders' => $orderCounts['awaiting'] ?? 0,
            'late_dispatch' => $orderCounts[SubOrderRepository::FILTER_LATE] ?? 0,
            'order_value_month' => $this->subOrderRepository->orderValueSince($vendor->id, now()->startOfMonth()),
            'catalog_rejected' => $vendor->products->where('source', 'catalog')->whereIn('status', [ProductStatus::REJECTED, ProductStatus::REVISION])->count(),
        ];
    }

    /**
     * The items needing the vendor's attention, most urgent first.
     *
     * @return array<int, array{tone: string, title: string, subtitle: string, action: string, url: string, critical: bool}>
     */
    public function actions(Vendor $vendor): array
    {
        $actions = [];

        foreach ($this->complaintRepository->awaitingVendor($vendor->id) as $complaint) {
            $actions[] = $this->action(
                'red',
                trans('marketplace::app.vendor.dashboard.actions.complaint', ['reference' => $complaint->reference]),
                trans('marketplace::app.vendor.dashboard.actions.respond-by', ['time' => $complaint->respond_by->diffForHumans()]),
                'respond',
                route('vendor.complaints.show', $complaint->id),
                true
            );
        }

        foreach ($this->subOrderRepository->needingAction($vendor->id) as $subOrder) {
            $actions[] = match (true) {
                $subOrder->status->value === 'awaiting' => $this->action(
                    'amber',
                    trans('marketplace::app.vendor.dashboard.actions.new-order', ['number' => $subOrder->increment_id]),
                    trans('marketplace::app.vendor.dashboard.actions.accept-by', ['time' => $subOrder->accept_by->diffForHumans()]),
                    'review',
                    route('vendor.orders.show', $subOrder->id),
                    $subOrder->accept_by->lt(now()->addHours(12))
                ),
                $subOrder->hasOpenCancelRequest() => $this->action('amber', trans('marketplace::app.vendor.dashboard.actions.cancel-request', ['number' => $subOrder->increment_id]), (string) $subOrder->cancel_request_reason, 'review', route('vendor.orders.show', $subOrder->id), false),
                default => $this->action('red', trans('marketplace::app.vendor.dashboard.actions.late', ['number' => $subOrder->increment_id]), trans('marketplace::app.vendor.dashboard.actions.promised', ['date' => $subOrder->promised_by->toFormattedDateString()]), 'dispatch', route('vendor.orders.show', $subOrder->id), true),
            };
        }

        if (in_array($vendor->status, [VendorStatus::CHANGES_REQUESTED, VendorStatus::REJECTED], true)) {
            $actions[] = $this->action('red', trans('marketplace::app.vendor.dashboard.actions.application-'.$vendor->status->value), (string) $vendor->review_note, 'fix', route('vendor.onboarding.index'), true);
        }

        foreach ($vendor->certificates as $certificate) {
            if ($certificate->status === ReviewStatus::EXPIRED) {
                $actions[] = $this->action('red', trans('marketplace::app.vendor.dashboard.actions.certificate-expired', ['type' => trans('marketplace::app.certificate-types.'.$certificate->type->value)]), $certificate->number, 'renew', route('vendor.kyc.index').'#certificates', true);
            } elseif ($certificate->expiresWithin(config('marketplace.certificate_expiry_warning_days'))) {
                $actions[] = $this->action('amber', trans('marketplace::app.vendor.dashboard.actions.certificate-expiring', ['type' => trans('marketplace::app.certificate-types.'.$certificate->type->value), 'days' => $certificate->daysLeft()]), $certificate->number, 'renew', route('vendor.kyc.index').'#certificates', false);
            }
        }

        foreach ($vendor->documents->where('status', ReviewStatus::REJECTED) as $document) {
            $actions[] = $this->action('red', trans('marketplace::app.vendor.dashboard.actions.document-rejected', ['type' => trans('marketplace::app.document-types.'.$document->type->value)]), (string) $document->rejection_reason, 're-upload', route('vendor.kyc.index'), true);
        }

        foreach ($vendor->products->where('source', 'catalog')->whereIn('status', [ProductStatus::REJECTED, ProductStatus::REVISION]) as $product) {
            $actions[] = $this->action('red', trans('marketplace::app.vendor.dashboard.actions.product-'.$product->status->value, ['product' => $product->name]), (string) $product->review_note, 'edit-spec', route('vendor.catalog.edit', $product->id), true);
        }

        foreach ($this->lowStock($vendor) as $product) {
            $actions[] = $this->action('amber', trans('marketplace::app.vendor.dashboard.actions.low-stock', ['product' => $product->name]), trans('marketplace::app.vendor.dashboard.actions.stock-left', ['stock' => number_format($product->stock), 'level' => number_format($product->reorder_level)]), 'restock', route('vendor.catalog.show', $product->id).'#restock', $product->stock === 0);
        }

        if ($vendor->bankAccount?->status === ReviewStatus::REJECTED) {
            $actions[] = $this->action('red', trans('marketplace::app.vendor.dashboard.actions.bank-rejected'), (string) $vendor->bankAccount->rejection_reason, 'fix', route('vendor.kyc.index').'#bank', true);
        }

        if ($vendor->status->canSubmit()) {
            $progress = $this->onboardingService->progress($vendor);

            $actions[] = $this->action('blue', trans('marketplace::app.vendor.dashboard.actions.finish-onboarding'), trans('marketplace::app.vendor.dashboard.actions.progress', ['progress' => $progress]), $progress === 100 ? 'submit' : 'continue', route('vendor.onboarding.index'), false);
        }

        usort($actions, fn ($a, $b) => $b['critical'] <=> $a['critical']);

        return $actions;
    }

    /**
     * The vendor's live products at or below their reorder level.
     */
    protected function lowStock(Vendor $vendor)
    {
        return $vendor->products
            ->where('source', 'catalog')
            ->whereIn('status', [ProductStatus::LIVE, ProductStatus::PAUSED])
            ->filter(fn ($product) => $product->isLowStock());
    }

    /**
     * Build a single action-needed row.
     */
    protected function action(string $tone, string $title, string $subtitle, string $action, string $url, bool $critical): array
    {
        return compact('tone', 'title', 'subtitle', 'action', 'url', 'critical');
    }
}
