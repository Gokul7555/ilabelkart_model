<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;

// ============================================================================
// Panel Pages
// ============================================================================

it('renders every vendor panel page', function (string $route) {
    $this->actingAs($this->createVendorUser(), 'vendor');

    $this->get(route($route))->assertOk();
})->with([
    'vendor.dashboard.index',
    'vendor.onboarding.index',
    'vendor.company.edit',
    'vendor.kyc.index',
    'vendor.capabilities.edit',
]);

it('redirects a guest to the sign in page', function () {
    $this->get(route('vendor.dashboard.index'))->assertRedirect(route('marketplace.login'));
});

// ============================================================================
// Checklist Steps
// ============================================================================

it('saves company details', function () {
    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->put(route('vendor.company.update'), [
        'company_name' => 'Nova Labels',
        'legal_name' => 'Nova Labels Pvt Ltd',
        'business_type' => 'private_limited',
        'gstin' => '27aabcn1234f1z5',
        'pan' => 'aabcn1234f',
        'phone' => '9876543210',
        'address_line1' => '12 MIDC Road',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'pincode' => '400001',
    ])->assertRedirect(route('vendor.onboarding.index'));

    expect($user->vendor->fresh())
        ->gstin->toBe('27AABCN1234F1Z5')
        ->pan->toBe('AABCN1234F');
});

it('uploads a KYC document as pending and re-upload resets a rejection', function () {
    Storage::fake('local');

    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->post(route('vendor.kyc.documents.store', 'pan'), [
        'number' => 'AABCN1234F',
        'file' => UploadedFile::fake()->create('pan.pdf', 100, 'application/pdf'),
    ])->assertRedirect(route('vendor.kyc.index'));

    $document = $user->vendor->documents()->firstOrFail();

    expect($document->status)->toBe(ReviewStatus::PENDING);

    Storage::disk('local')->assertExists($document->path);

    $document->update(['status' => ReviewStatus::REJECTED, 'rejection_reason' => 'Image not clear']);

    $this->post(route('vendor.kyc.documents.store', 'pan'), [
        'file' => UploadedFile::fake()->create('pan-clear.pdf', 100, 'application/pdf'),
    ]);

    expect($document->fresh())
        ->status->toBe(ReviewStatus::PENDING)
        ->rejection_reason->toBeNull()
        ->original_name->toBe('pan-clear.pdf');

    Storage::disk('local')->assertMissing($document->path);
});

it('stores the bank account number encrypted and sends a changed verified account back to pending', function () {
    Notification::fake();

    $user = $this->createVendorUser();

    $this->completeOnboarding($user);

    $user->vendor->bankAccount->update(['status' => ReviewStatus::VERIFIED]);

    $this->actingAs($user, 'vendor')->put(route('vendor.kyc.bank.update'), [
        'account_holder' => 'Nova Labels Pvt Ltd',
        'account_number' => '998877665544',
        'account_number_confirmation' => '998877665544',
        'ifsc' => 'icic0001234',
        'bank_name' => 'ICICI Bank',
    ])->assertSessionHas('success');

    $account = $user->vendor->bankAccount()->first();

    expect($account->status)->toBe(ReviewStatus::PENDING)
        ->and($account->account_number)->toBe('998877665544')
        ->and($account->account_last4)->toBe('5544')
        ->and($account->getRawOriginal('account_number'))->not->toContain('998877665544');
});

it('saves capabilities', function () {
    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->put(route('vendor.capabilities.update'), [
        'print_methods' => ['woven', 'heat_transfer'],
        'materials' => ['satin'],
        'machines_text' => "Loom A\n\nLoom B",
        'monthly_capacity' => 100000,
        'lead_time_days' => 10,
    ])->assertRedirect(route('vendor.capabilities.edit'));

    expect($user->vendor->capability->machines)->toBe(['Loom A', 'Loom B'])
        ->and($user->vendor->capability->isComplete())->toBeTrue();
});

it('adds and renews a certificate', function () {
    Storage::fake('local');

    $user = $this->createVendorUser();

    $payload = [
        'type' => 'oeko_tex',
        'number' => 'OT-123',
        'issued_on' => now()->subYear()->toDateString(),
        'expires_on' => now()->addDays(10)->toDateString(),
        'file' => UploadedFile::fake()->create('oeko.pdf', 50, 'application/pdf'),
    ];

    $this->actingAs($user, 'vendor')->post(route('vendor.kyc.certificates.store'), $payload)->assertSessionHas('success');

    $certificate = $user->vendor->certificates()->firstOrFail();

    $certificate->update(['status' => ReviewStatus::EXPIRED]);

    $this->post(route('vendor.kyc.certificates.store'), array_merge($payload, [
        'certificate_id' => $certificate->id,
        'expires_on' => now()->addYear()->toDateString(),
        'file' => UploadedFile::fake()->create('oeko-2.pdf', 50, 'application/pdf'),
    ]))->assertSessionHas('success');

    expect($user->vendor->certificates()->count())->toBe(1)
        ->and($certificate->fresh()->status)->toBe(ReviewStatus::PENDING);
});

it('does not let a vendor download another vendor\'s file', function () {
    $owner = $this->createVendorUser();

    $this->completeOnboarding($owner);

    $document = $owner->vendor->documents()->first();

    $this->actingAs($this->createVendorUser(), 'vendor')
        ->get(route('vendor.kyc.files.download', ['document', $document->id]))
        ->assertNotFound();
});

// ============================================================================
// Submission
// ============================================================================

it('refuses to submit an incomplete application', function () {
    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->post(route('vendor.onboarding.submit'))
        ->assertSessionHas('error', trans('marketplace::app.vendor.onboarding.incomplete'));

    expect($user->vendor->fresh()->status)->toBe(VendorStatus::ONBOARDING);
});

it('submits a complete application for review', function () {
    Notification::fake();

    $user = $this->createVendorUser();

    $this->completeOnboarding($user);

    $this->actingAs($user, 'vendor')->post(route('vendor.onboarding.submit'))
        ->assertRedirect(route('vendor.onboarding.index'));

    expect($user->vendor->fresh())
        ->status->toBe(VendorStatus::UNDER_REVIEW)
        ->submitted_at->not->toBeNull();
});
