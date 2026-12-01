<?php

namespace Webkul\Marketplace\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Repositories\VendorUserRepository;

class SessionController extends Controller
{
    /**
     * The failed attempts allowed per email address and IP before a lockout.
     */
    public const MAX_ATTEMPTS = 6;

    /**
     * Create a new controller instance.
     */
    public function __construct(protected VendorUserRepository $vendorUserRepository) {}

    /**
     * Show the unified sign-in page for vendors and buyers.
     */
    public function create(): View|RedirectResponse
    {
        if (auth()->guard('vendor')->check()) {
            return redirect()->route('vendor.dashboard.index');
        }

        if (auth()->guard('customer')->check()) {
            return redirect()->route('shop.home.index');
        }

        return view('marketplace::auth.login');
    }

    /**
     * Sign the user in, detecting whether the email belongs to a vendor or a buyer.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            return $this->failed(trans('marketplace::app.auth.login.throttled', [
                'seconds' => RateLimiter::availableIn($throttleKey),
            ]));
        }

        $vendorUser = $this->vendorUserRepository->findOneByField('email', $credentials['email']);

        $response = ($vendorUser ? $this->attemptVendor($request, $vendorUser, $credentials) : null)
            ?? $this->attemptCustomer($request, $credentials);

        if ($response) {
            RateLimiter::clear($throttleKey);

            return $response;
        }

        RateLimiter::hit($throttleKey, 60);

        return $this->failed(trans('marketplace::app.auth.login.invalid'));
    }

    /**
     * Sign the vendor user out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        auth()->guard('vendor')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('marketplace.login');
    }

    /**
     * Try the vendor guard; null means the credentials did not match.
     */
    protected function attemptVendor(Request $request, VendorUser $vendorUser, array $credentials): ?RedirectResponse
    {
        if (! auth()->guard('vendor')->attempt($credentials, $request->boolean('remember'))) {
            return null;
        }

        if (! $vendorUser->is_active) {
            auth()->guard('vendor')->logout();

            return $this->failed(trans('marketplace::app.auth.login.deactivated'));
        }

        $request->session()->regenerate();

        $vendorUser->forceFill(['last_login_at' => now()])->save();

        if (! $vendorUser->isFullyVerified()) {
            return redirect()->route('vendor.verify.show');
        }

        return redirect()->intended(route('vendor.dashboard.index'))
            ->with('success', trans('marketplace::app.auth.login.welcome', ['name' => $vendorUser->name]));
    }

    /**
     * Try the storefront customer guard, applying the same checks as the shop sign-in.
     */
    protected function attemptCustomer(Request $request, array $credentials): ?RedirectResponse
    {
        $credentials['channel_id'] = core()->getCurrentChannel()->id;

        if (! auth()->guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            return null;
        }

        $customer = auth()->guard('customer')->user();

        if (! $customer->status) {
            auth()->guard('customer')->logout();

            return $this->failed(trans('shop::app.customers.login-form.not-activated'));
        }

        if (! $customer->is_verified) {
            auth()->guard('customer')->logout();

            return $this->failed(trans('shop::app.customers.login-form.verify-first'));
        }

        $request->session()->regenerate();

        Event::dispatch('customer.after.login', $customer);

        return redirect()->to(session()->pull('shop.url.intended', route('shop.home.index')));
    }

    /**
     * Send the user back to the form with an error, keeping the email address.
     */
    protected function failed(string $message): RedirectResponse
    {
        return redirect()->route('marketplace.login')
            ->withInput(request()->only('email'))
            ->with('error', $message);
    }
}
