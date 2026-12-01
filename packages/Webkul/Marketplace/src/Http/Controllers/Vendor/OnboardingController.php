<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\Notifier;
use Webkul\Marketplace\Services\OnboardingService;

class OnboardingController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected OnboardingService $onboardingService,
        protected VendorRepository $vendorRepository,
        protected Notifier $notifier,
    ) {}

    /**
     * Show the onboarding checklist.
     */
    public function index(): View
    {
        $vendor = $this->vendor();

        return view('marketplace::vendor.onboarding', [
            'vendor' => $vendor,
            'steps' => $this->onboardingService->steps($vendor),
            'progress' => $this->onboardingService->progress($vendor),
            'canSubmit' => $this->onboardingService->canSubmit($vendor),
        ]);
    }

    /**
     * Submit the application for admin review.
     */
    public function submit(): RedirectResponse
    {
        $vendor = $this->vendor();

        if (! $this->onboardingService->canSubmit($vendor)) {
            return back()->with('error', trans('marketplace::app.vendor.onboarding.incomplete'));
        }

        Event::dispatch('marketplace.vendor.submit.before', $vendor);

        $vendor = $this->vendorRepository->update([
            'status' => VendorStatus::UNDER_REVIEW,
            'submitted_at' => now(),
        ], $vendor->id);

        Event::dispatch('marketplace.vendor.submit.after', $vendor);

        $this->notifier->admin($vendor, 'submitted');

        return redirect()->route('vendor.onboarding.index')
            ->with('success', trans('marketplace::app.vendor.onboarding.submitted'));
    }
}
