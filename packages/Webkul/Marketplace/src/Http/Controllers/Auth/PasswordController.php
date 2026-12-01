<?php

namespace Webkul\Marketplace\Http\Controllers\Auth;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;
use Webkul\Marketplace\Http\Controllers\Controller;
use Webkul\Marketplace\Models\VendorUser;

class PasswordController extends Controller
{
    /**
     * Show the forgot-password form.
     */
    public function request(): View
    {
        return view('marketplace::auth.forgot-password');
    }

    /**
     * Email a reset link; the response is the same whether or not the address is registered.
     */
    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::broker('vendor_users')->sendResetLink($request->only('email'));

        return back()->with('success', trans('marketplace::app.auth.forgot.sent'));
    }

    /**
     * Show the reset-password form.
     */
    public function edit(Request $request, string $token): View
    {
        return view('marketplace::auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Reset the password with the emailed token.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()],
        ]);

        $status = Password::broker('vendor_users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (VendorUser $user, string $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->with('error', trans($status));
        }

        return redirect()->route('marketplace.login')->with('success', trans('marketplace::app.auth.reset.done'));
    }
}
