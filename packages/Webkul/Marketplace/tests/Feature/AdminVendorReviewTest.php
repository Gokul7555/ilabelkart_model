<?php

use Illuminate\Support\Facades\Notification;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Notifications\VendorUpdate;

// ============================================================================
// Queue
// ============================================================================

it('lists vendors under review', function () {
    $user = $this->createVendorUser(['company_name' => 'Queue Labels Co'], VendorStatus::UNDER_REVIEW);

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.vendors.index'))
        ->assertOk()
        ->assertSeeText('Queue Labels Co');

    $this->get(route('admin.marketplace.vendors.view', $user->vendor_id))
        ->assertOk()
        ->assertSeeText('Queue Labels Co');
});

it('blocks an admin without marketplace permission', function () {
    $this->loginAsAdminWithPermissions(['dashboard']);

    $this->get(route('admin.marketplace.vendors.index'))->assertStatus(401);
});

// ============================================================================
// Item Reviews
// ============================================================================

it('rejects a document with a reason and notifies the vendor', function () {
    Notification::fake();

    $user = $this->createVendorUser([], VendorStatus::UNDER_REVIEW);

    $this->completeOnboarding($user);

    $document = $user->vendor->documents()->first();

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.vendors.documents.review', [$user->vendor_id, $document->id]), ['status' => 'rejected'])
        ->assertSessionHasErrors('reason');

    $this->post(route('admin.marketplace.vendors.documents.review', [$user->vendor_id, $document->id]), [
        'status' => 'rejected',
        'reason' => 'Image not clear',
    ])->assertSessionHas('success');

    expect($document->fresh())
        ->status->toBe(ReviewStatus::REJECTED)
        ->rejection_reason->toBe('Image not clear');

    Notification::assertSentTo($user, VendorUpdate::class, fn ($notification) => $notification->event === 'document-rejected');
});

// ============================================================================
// Decisions
// ============================================================================

it('does not approve until documents and bank are verified', function () {
    $user = $this->createVendorUser([], VendorStatus::UNDER_REVIEW);

    $this->completeOnboarding($user);

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.vendors.decide', $user->vendor_id), ['decision' => 'approve'])
        ->assertSessionHas('error');

    expect($user->vendor->fresh()->status)->toBe(VendorStatus::UNDER_REVIEW);
});

it('approves a fully verified vendor', function () {
    Notification::fake();

    $user = $this->createVendorUser([], VendorStatus::UNDER_REVIEW);

    $this->completeOnboarding($user);

    $admin = $this->loginAsAdmin();

    foreach ($user->vendor->documents as $document) {
        $this->post(route('admin.marketplace.vendors.documents.review', [$user->vendor_id, $document->id]), ['status' => 'verified']);
    }

    $this->post(route('admin.marketplace.vendors.bank.review', $user->vendor_id), ['status' => 'verified']);

    $this->post(route('admin.marketplace.vendors.decide', $user->vendor_id), ['decision' => 'approve'])
        ->assertRedirect(route('admin.marketplace.vendors.view', $user->vendor_id));

    expect($user->vendor->fresh())
        ->status->toBe(VendorStatus::ACTIVE)
        ->approved_at->not->toBeNull()
        ->reviewed_by->toBe($admin->id);

    Notification::assertSentTo($user, VendorUpdate::class, fn ($notification) => $notification->event === 'application-approve');
});

it('asks for changes with a note the vendor can resubmit from', function () {
    Notification::fake();

    $user = $this->createVendorUser([], VendorStatus::UNDER_REVIEW);

    $this->completeOnboarding($user);

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.vendors.decide', $user->vendor_id), ['decision' => 'request-changes'])
        ->assertSessionHasErrors('note');

    $this->post(route('admin.marketplace.vendors.decide', $user->vendor_id), [
        'decision' => 'request-changes',
        'note' => 'Upload a clearer GST certificate.',
    ]);

    expect($user->vendor->fresh())
        ->status->toBe(VendorStatus::CHANGES_REQUESTED)
        ->review_note->toBe('Upload a clearer GST certificate.');

    $this->actingAs($user->fresh(), 'vendor')->post(route('vendor.onboarding.submit'))->assertSessionHas('success');

    expect($user->vendor->fresh()->status)->toBe(VendorStatus::UNDER_REVIEW);
});
