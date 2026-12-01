<?php

namespace Webkul\Marketplace\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\Notifier;
use Webkul\Marketplace\Services\OtpService;

class RegistrationController extends Controller
{
    /**
     * The format of a 15-character Indian GSTIN.
     */
    public const GSTIN_PATTERN = '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/';

    /**
     * The format of a 10-digit Indian mobile number.
     */
    public const MOBILE_PATTERN = '/^[6-9]\d{9}$/';

    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected VendorRepository $vendorRepository,
        protected OtpService $otpService,
        protected Notifier $notifier,
    ) {}

    /**
     * Show the vendor registration form.
     */
    public function create(): View|RedirectResponse
    {
        if (auth()->guard('vendor')->check()) {
            return redirect()->route('vendor.dashboard.index');
        }

        return view('marketplace::auth.register');
    }

    /**
     * Register the vendor and its owner account, then start email and mobile verification.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['gstin' => $request->filled('gstin') ? strtoupper(trim($request->input('gstin'))) : null]);

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:191'],
            'gstin' => ['nullable', 'regex:'.self::GSTIN_PATTERN],
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191', 'unique:marketplace_vendor_users,email', 'unique:customers,email'],
            'mobile' => ['required', 'regex:'.self::MOBILE_PATTERN],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'terms' => ['accepted'],
        ]);

        $user = $this->vendorRepository->createWithOwner($data);

        auth()->guard('vendor')->login($user);

        $request->session()->regenerate();

        foreach (OtpService::CHANNELS as $channel) {
            $this->otpService->send($user, $channel);
        }

        $this->notifier->admin($user->vendor, 'registered');

        return redirect()->route('vendor.verify.show');
    }
}
