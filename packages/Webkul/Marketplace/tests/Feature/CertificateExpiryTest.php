<?php

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Notifications\VendorUpdate;

// ============================================================================
// Daily Expiry Check
// ============================================================================

it('warns once about a certificate expiring within 30 days', function () {
    Notification::fake();

    $user = $this->createVendorUser();

    $certificate = $user->vendor->certificates()->create([
        'type' => 'fsc',
        'number' => 'FSC-1',
        'issued_on' => now()->subYear(),
        'expires_on' => now()->addDays(20),
        'path' => 'x.pdf',
        'original_name' => 'x.pdf',
        'status' => ReviewStatus::VERIFIED,
    ]);

    $this->artisan('marketplace:certificates:check')->assertSuccessful();

    $this->artisan('marketplace:certificates:check')->assertSuccessful();

    Notification::assertSentToTimes($user, VendorUpdate::class, 1);

    expect($certificate->fresh()->expiry_notified_at)->not->toBeNull();
});

it('expires a certificate past its date and fires the expired event', function () {
    Notification::fake();

    Event::fake(['marketplace.certificate.expired']);

    $user = $this->createVendorUser();

    $certificate = $user->vendor->certificates()->create([
        'type' => 'gots',
        'number' => 'G-1',
        'issued_on' => now()->subYears(2),
        'expires_on' => now()->subDay(),
        'path' => 'x.pdf',
        'original_name' => 'x.pdf',
        'status' => ReviewStatus::VERIFIED,
    ]);

    $this->artisan('marketplace:certificates:check')->assertSuccessful();

    expect($certificate->fresh()->status)->toBe(ReviewStatus::EXPIRED);

    Event::assertDispatched('marketplace.certificate.expired');
});
