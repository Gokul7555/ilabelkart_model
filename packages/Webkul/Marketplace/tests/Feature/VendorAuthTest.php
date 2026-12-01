<?php

use Illuminate\Support\Facades\Notification;
use Webkul\Customer\Models\Customer;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Notifications\EmailOtp;
use Webkul\Marketplace\Services\Sms\SmsGateway;

// ============================================================================
// Unified Sign In
// ============================================================================

it('renders the unified sign in page', function () {
    $this->get(route('marketplace.login'))
        ->assertOk()
        ->assertSeeText(trans('marketplace::app.auth.login.title'))
        ->assertSeeText(trans('marketplace::app.auth.login.become-vendor'));
});

it('signs a verified vendor in and sends them to the dashboard', function () {
    $user = $this->createVendorUser();

    $this->post(route('marketplace.login.store'), ['email' => $user->email, 'password' => 'Secret@123'])
        ->assertRedirect(route('vendor.dashboard.index'));

    $this->assertAuthenticatedAs($user, 'vendor');
});

it('sends an unverified vendor to the verification page after sign in', function () {
    $user = $this->createVendorUser();

    $user->forceFill(['mobile_verified_at' => null])->save();

    $this->post(route('marketplace.login.store'), ['email' => $user->email, 'password' => 'Secret@123'])
        ->assertRedirect(route('vendor.verify.show'));
});

it('rejects a wrong password', function () {
    $user = $this->createVendorUser();

    $this->post(route('marketplace.login.store'), ['email' => $user->email, 'password' => 'Wrong@123'])
        ->assertRedirect(route('marketplace.login'))
        ->assertSessionHas('error', trans('marketplace::app.auth.login.invalid'));

    $this->assertGuest('vendor');
});

it('signs a buyer in through the same form', function () {
    $customer = Customer::factory()->create(['password' => bcrypt('Buyer@123'), 'is_verified' => 1, 'status' => 1]);

    $this->post(route('marketplace.login.store'), ['email' => $customer->email, 'password' => 'Buyer@123'])
        ->assertRedirect(route('shop.home.index'));

    $this->assertAuthenticatedAs($customer, 'customer');
});

it('refuses a deactivated vendor user', function () {
    $user = $this->createVendorUser();

    $user->update(['is_active' => false]);

    $this->post(route('marketplace.login.store'), ['email' => $user->email, 'password' => 'Secret@123'])
        ->assertSessionHas('error', trans('marketplace::app.auth.login.deactivated'));

    $this->assertGuest('vendor');
});

// ============================================================================
// Registration And Verification
// ============================================================================

it('registers a vendor in onboarding status and sends both codes', function () {
    Notification::fake();

    $sms = fakeSmsGateway();

    $this->post(route('marketplace.register.store'), [
        'company_name' => 'Weave Works',
        'gstin' => '27aabcw1234f1z5',
        'name' => 'Ravi Kumar',
        'email' => 'ravi@weaveworks.in',
        'mobile' => '9123456780',
        'password' => 'Secret@123',
        'password_confirmation' => 'Secret@123',
        'terms' => '1',
    ])->assertRedirect(route('vendor.verify.show'));

    $user = VendorUser::where('email', 'ravi@weaveworks.in')->firstOrFail();

    expect($user->vendor->status)->toBe(VendorStatus::ONBOARDING)
        ->and($user->vendor->gstin)->toBe('27AABCW1234F1Z5')
        ->and($user->isOwner())->toBeTrue()
        ->and($sms->messages)->toHaveCount(1);

    Notification::assertSentTo($user, EmailOtp::class);
});

it('validates the registration form', function () {
    $this->post(route('marketplace.register.store'), [
        'company_name' => '',
        'gstin' => 'BAD',
        'email' => 'not-an-email',
        'mobile' => '12345',
        'password' => 'short',
    ])->assertSessionHasErrors(['company_name', 'gstin', 'name', 'email', 'mobile', 'password', 'terms']);
});

it('verifies email and mobile with the codes that were sent', function () {
    Notification::fake();

    $sms = fakeSmsGateway();

    $user = $this->createVendorUser();

    $user->forceFill(['email_verified_at' => null, 'mobile_verified_at' => null])->save();

    $this->actingAs($user, 'vendor');

    $this->get(route('vendor.dashboard.index'))->assertRedirect(route('vendor.verify.show'));

    $this->post(route('vendor.verify.send', 'email'))->assertSessionHas('success');

    $this->post(route('vendor.verify.send', 'mobile'))->assertSessionHas('success');

    $emailCode = null;

    Notification::assertSentTo($user, EmailOtp::class, function (EmailOtp $notification) use (&$emailCode) {
        $emailCode = $notification->code;

        return true;
    });

    preg_match('/\d{6}/', $sms->messages[0], $match);

    $this->post(route('vendor.verify.store', 'email'), ['code' => $emailCode === '000000' ? '111111' : '000000'])
        ->assertSessionHas('error');

    $this->post(route('vendor.verify.store', 'email'), ['code' => $emailCode])->assertSessionHas('success');

    $this->post(route('vendor.verify.store', 'mobile'), ['code' => $match[0]])
        ->assertRedirect(route('vendor.onboarding.index'));

    expect($user->fresh()->isFullyVerified())->toBeTrue();
});

/**
 * Bind an in-memory SMS gateway and return it.
 */
function fakeSmsGateway(): object
{
    $gateway = new class implements SmsGateway
    {
        public array $messages = [];

        public function send(string $mobile, string $message): void
        {
            $this->messages[] = $message;
        }
    };

    app()->instance(SmsGateway::class, $gateway);

    return $gateway;
}
