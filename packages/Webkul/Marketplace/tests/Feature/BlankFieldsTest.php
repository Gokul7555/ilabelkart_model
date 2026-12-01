<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\VendorProduct;

beforeEach(function () {
    Storage::fake('public');

    Notification::fake();
});

// ============================================================================
// Optional Fields Left Blank, As A Browser Submits Them
// ============================================================================

it('saves a product whose optional fields are left blank', function (string $action) {
    $user = $this->createVendorUser([], VendorStatus::ACTIVE);

    $this->actingAs($user, 'vendor')->post(route('vendor.catalog.store'), $this->listingPayload([
        'action' => $action,
        'category_id' => '',
        'finish' => '',
        'description' => '',
        'required_certificate' => '',
        'tiers' => [
            ['qty' => '1000', 'price' => '2.00'],
            ['qty' => '', 'price' => ''],
            ['qty' => '', 'price' => ''],
        ],
    ]))->assertRedirect();

    $listing = VendorProduct::where('vendor_id', $user->vendor_id)->firstOrFail();

    expect($listing->required_certificate)->toBeNull()
        ->and($listing->category_id)->toBeNull()
        ->and($listing->finish)->toBeNull()
        ->and($listing->status)->toBe($action === 'submit' ? ProductStatus::PENDING : ProductStatus::DRAFT);

    $this->get(route('vendor.catalog.show', $listing->id))->assertOk();

    if ($action === 'draft') {
        $this->get(route('vendor.catalog.edit', $listing->id))->assertOk();
    }
})->with(['draft', 'submit']);

it('updates a product and clears its certificate with a blank value', function () {
    $listing = $this->createPendingListing(null, ['action' => 'draft', 'required_certificate' => 'oeko_tex']);

    $this->put(route('vendor.catalog.update', $listing->id), $this->listingPayload([
        'action' => 'draft',
        'required_certificate' => '',
        'category_id' => '',
        'photos' => [],
    ]))->assertRedirect(route('vendor.catalog.show', $listing->id));

    expect($listing->fresh()->required_certificate)->toBeNull();
});

it('restocks with the reorder level left blank', function () {
    $listing = $this->createLiveListing();

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->post(route('vendor.catalog.restock', $listing->id), ['stock' => '500', 'reorder_level' => ''])
        ->assertSessionHas('success');

    expect($listing->fresh())
        ->stock->toBe(500)
        ->reorder_level->toBe(2000);
});

it('saves capabilities with the optional numbers left blank', function () {
    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->put(route('vendor.capabilities.update'), [
        'print_methods' => ['woven'],
        'materials' => ['satin'],
        'machines_text' => '',
        'max_colors' => '',
        'min_size_mm' => '',
        'max_size_mm' => '',
        'monthly_capacity' => '1000',
        'lead_time_days' => '7',
    ])->assertRedirect(route('vendor.capabilities.edit'));

    expect($user->vendor->capability)
        ->max_colors->toBeNull()
        ->min_size_mm->toBeNull();
});

it('saves company and bank details with the optional fields left blank', function () {
    $user = $this->createVendorUser();

    $this->actingAs($user, 'vendor')->put(route('vendor.company.update'), [
        'company_name' => 'Nova Labels',
        'legal_name' => 'Nova Labels Pvt Ltd',
        'business_type' => 'llp',
        'gstin' => '27AABCN1234F1Z5',
        'pan' => 'AABCN1234F',
        'phone' => '9876543210',
        'website' => '',
        'address_line1' => '12 MIDC Road',
        'address_line2' => '',
        'city' => 'Mumbai',
        'state' => 'Maharashtra',
        'pincode' => '400001',
        'about' => '',
    ])->assertRedirect(route('vendor.onboarding.index'));

    $this->put(route('vendor.kyc.bank.update'), [
        'account_holder' => 'Nova Labels',
        'account_number' => '123456789012',
        'account_number_confirmation' => '123456789012',
        'ifsc' => 'HDFC0001234',
        'bank_name' => 'HDFC',
        'branch' => '',
    ])->assertSessionHas('success');

    $this->post(route('vendor.kyc.documents.store', 'pan'), [
        'number' => '',
        'file' => UploadedFile::fake()->create('pan.pdf', 10, 'application/pdf'),
    ])->assertSessionHas('success');

    expect($user->vendor->fresh()->website)->toBeNull()
        ->and($user->vendor->fresh()->bankAccount->branch)->toBeNull();
});

it('registers a vendor with the GSTIN left blank', function () {
    $this->post(route('marketplace.register.store'), [
        'company_name' => 'Blank Labels',
        'gstin' => '',
        'name' => 'Ravi',
        'email' => 'blank@labels.in',
        'mobile' => '9123456780',
        'password' => 'Secret@123',
        'password_confirmation' => 'Secret@123',
        'terms' => '1',
    ])->assertRedirect(route('vendor.verify.show'));
});

it('clears a vendor commission rate with a blank value', function () {
    $user = $this->createVendorUser();

    $user->vendor->update(['commission_rate' => 5]);

    $this->loginAsAdmin();

    $this->put(route('admin.marketplace.commission.vendors.update', $user->vendor_id), ['commission_rate' => ''])->assertSessionHas('success');

    expect($user->vendor->fresh()->commission_rate)->toBeNull();
});
