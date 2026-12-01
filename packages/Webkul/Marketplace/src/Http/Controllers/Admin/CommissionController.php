<?php

namespace Webkul\Marketplace\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\CommissionRuleRepository;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\MarketplaceSettings;

class CommissionController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected CommissionRuleRepository $commissionRuleRepository,
        protected CategoryRepository $categoryRepository,
        protected VendorRepository $vendorRepository,
        protected MarketplaceSettings $settings,
    ) {}

    /**
     * Show the default rates, category rules and vendor overrides.
     */
    public function index(): View
    {
        return view('marketplace::admin.commission.index', [
            'settings' => $this->settings,
            'rules' => $this->commissionRuleRepository->with('category')->all(),
            'categories' => $this->categoryRepository->getCategoryTree(),
            'vendorOverrides' => $this->vendorRepository->scopeQuery(fn ($query) => $query->whereNotNull('commission_rate')->orderBy('company_name'))->all(),
        ]);
    }

    /**
     * Create or update a category's commission rate.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $this->commissionRuleRepository->updateOrCreate(['category_id' => $data['category_id']], ['rate' => $data['rate']]);

        return back()->with('success', trans('marketplace::app.settlements.flash.rule-saved'));
    }

    /**
     * Remove a category rule; the category falls back to the default rate.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->commissionRuleRepository->delete($id);

        return back()->with('success', trans('marketplace::app.settlements.flash.rule-deleted'));
    }

    /**
     * Set or clear a vendor's own commission rate.
     */
    public function updateVendor(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100']]);

        $this->vendorRepository->update(['commission_rate' => $data['commission_rate'] ?? null], $id);

        return back()->with('success', trans('marketplace::app.settlements.flash.vendor-rate-saved'));
    }
}
