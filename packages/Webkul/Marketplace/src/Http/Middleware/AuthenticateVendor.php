<?php

namespace Webkul\Marketplace\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateVendor
{
    /**
     * Require a signed-in, active vendor user; "verified" also requires a verified email and mobile, and "selling" an approved vendor.
     */
    public function handle(Request $request, Closure $next, ?string $requirement = null): Response
    {
        $guard = auth()->guard('vendor');

        if (! $guard->check()) {
            return redirect()->guest(route('marketplace.login'));
        }

        if (! $guard->user()->is_active) {
            $guard->logout();

            return redirect()->route('marketplace.login')->with('error', trans('marketplace::app.auth.login.deactivated'));
        }

        if (
            in_array($requirement, ['verified', 'selling'], true)
            && ! $guard->user()->isFullyVerified()
        ) {
            return redirect()->route('vendor.verify.show');
        }

        if (
            $requirement === 'selling'
            && ! $guard->user()->vendor->status->canSell()
        ) {
            return redirect()->route('vendor.onboarding.index')->with('warning', trans('marketplace::app.vendor.nav.locked'));
        }

        return $next($request);
    }
}
