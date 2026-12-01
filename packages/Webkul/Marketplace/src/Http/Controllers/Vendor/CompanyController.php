<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Auth\RegistrationController;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorRepository;

class CompanyController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected VendorRepository $vendorRepository) {}

    /**
     * Show the company details form.
     */
    public function edit(): View
    {
        return view('marketplace::vendor.company', ['vendor' => $this->vendor()]);
    }

    /**
     * Save the company details.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'gstin' => strtoupper(trim((string) $request->input('gstin'))),
            'pan' => strtoupper(trim((string) $request->input('pan'))),
        ]);

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:191'],
            'legal_name' => ['required', 'string', 'max:191'],
            'business_type' => ['required', Rule::in(config('marketplace.business_types'))],
            'gstin' => ['required', 'regex:'.RegistrationController::GSTIN_PATTERN],
            'pan' => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/'],
            'phone' => ['required', 'regex:'.RegistrationController::MOBILE_PATTERN],
            'website' => ['nullable', 'url', 'max:191'],
            'address_line1' => ['required', 'string', 'max:191'],
            'address_line2' => ['nullable', 'string', 'max:191'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
            'about' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->vendorRepository->update($data, $this->vendor()->id);

        return redirect()->route('vendor.onboarding.index')
            ->with('success', trans('marketplace::app.vendor.company.saved'));
    }
}
