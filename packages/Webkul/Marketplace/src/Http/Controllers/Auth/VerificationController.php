<?php

namespace Webkul\Marketplace\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Services\OtpService;

class VerificationController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected OtpService $otpService) {}

    /**
     * Show the email and mobile OTP verification page.
     */
    public function show(): View|RedirectResponse
    {
        if ($this->vendorUser()->isFullyVerified()) {
            return redirect()->route('vendor.onboarding.index');
        }

        return view('marketplace::auth.verify', ['user' => $this->vendorUser()]);
    }

    /**
     * Send a fresh code to the channel, at most three times a minute.
     */
    public function send(string $channel): RedirectResponse
    {
        $key = 'marketplace-otp-send|'.$this->vendorUser()->id.'|'.$channel;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('error', trans('marketplace::app.auth.verify.wait', ['seconds' => RateLimiter::availableIn($key)]));
        }

        RateLimiter::hit($key, 60);

        $this->otpService->send($this->vendorUser(), $channel);

        return back()->with('success', trans('marketplace::app.auth.verify.sent-'.$channel));
    }

    /**
     * Check the code entered for the channel.
     */
    public function verify(Request $request, string $channel): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:'.config('marketplace.otp.length')]]);

        if (! $this->otpService->verify($this->vendorUser(), $channel, $request->input('code'))) {
            return back()->with('error', trans('marketplace::app.auth.verify.invalid'));
        }

        if ($this->vendorUser()->fresh()->isFullyVerified()) {
            return redirect()->route('vendor.onboarding.index')
                ->with('success', trans('marketplace::app.auth.verify.complete'));
        }

        return back()->with('success', trans('marketplace::app.auth.verify.verified-'.$channel));
    }
}
