<?php

namespace Webkul\Marketplace\Http\Controllers;

use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller as BaseController;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Models\VendorUser;

class Controller extends BaseController
{
    use ValidatesRequests;

    /**
     * The signed-in vendor user.
     */
    protected function vendorUser(): VendorUser
    {
        return auth()->guard('vendor')->user();
    }

    /**
     * The vendor the signed-in user belongs to.
     */
    protected function vendor(): Vendor
    {
        return $this->vendorUser()->vendor;
    }

    /**
     * Run a sub-order action and redirect back with its success message, or with the reason it was refused.
     */
    protected function attempt(callable $action, string $successKey): RedirectResponse
    {
        try {
            $action();
        } catch (ActionNotAllowed $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', trans($successKey));
    }
}
