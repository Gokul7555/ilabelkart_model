<?php

namespace Webkul\Marketplace\Http\Controllers\Vendor;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;

class CapabilityController extends Controller
{
    /**
     * Show the production capabilities form.
     */
    public function edit(): View
    {
        return view('marketplace::vendor.capabilities', [
            'vendor' => $this->vendor(),
            'capability' => $this->vendor()->capability,
        ]);
    }

    /**
     * Save the production capabilities; vendors may update them at any time.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'machines' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $request->input('machines_text'))))),
        ]);

        $data = $request->validate([
            'print_methods' => ['required', 'array', 'min:1'],
            'print_methods.*' => [Rule::in(config('marketplace.print_methods'))],
            'materials' => ['required', 'array', 'min:1'],
            'materials.*' => [Rule::in(config('marketplace.materials'))],
            'machines' => ['array', 'max:50'],
            'machines.*' => ['string', 'max:191'],
            'max_colors' => ['nullable', 'integer', 'min:1', 'max:64'],
            'min_size_mm' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'max_size_mm' => ['nullable', 'integer', 'min:1', 'max:10000', 'gte:min_size_mm'],
            'monthly_capacity' => ['required', 'integer', 'min:1'],
            'lead_time_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        $vendor = $this->vendor();

        $vendor->capability()->updateOrCreate(['vendor_id' => $vendor->id], $data);

        return redirect()->route('vendor.capabilities.edit')
            ->with('success', trans('marketplace::app.vendor.capabilities.saved'));
    }
}
