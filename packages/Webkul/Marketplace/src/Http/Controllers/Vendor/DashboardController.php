<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\DashboardService;
use Webkul\Marketplace\Services\OnboardingService;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected DashboardService $dashboardService,
        protected OnboardingService $onboardingService,
        protected SubOrderRepository $subOrderRepository,
    ) {}

    /**
     * Show the vendor's daily dashboard.
     */
    public function index(): View
    {
        $vendor = $this->vendor();

        return view('marketplace::vendor.dashboard', [
            'vendor' => $vendor,
            'stats' => $this->dashboardService->stats($vendor),
            'actions' => $this->dashboardService->actions($vendor),
            'progress' => $this->onboardingService->progress($vendor),
            'recent' => $this->subOrderRepository->recentForVendor($vendor->id),
        ]);
    }
}
