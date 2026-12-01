<?php

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Customer\Models\Customer;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Notifications\VendorUpdate;

beforeEach(function () {
    Storage::fake('public');

    Notification::fake();
});

// ============================================================================
// Access
// ============================================================================

it('keeps the catalog locked until the vendor is approved', function () {
    $this->actingAs($this->createVendorUser(), 'vendor')
        ->get(route('vendor.catalog.index'))
        ->assertRedirect(route('vendor.onboarding.index'));
});

it('renders the catalog pages for an active vendor', function () {
    $user = $this->createVendorUser([], VendorStatus::ACTIVE);

    $listing = $this->createPendingListing($user, ['action' => 'draft']);

    $this->actingAs($user, 'vendor');

    $this->get(route('vendor.catalog.index'))->assertOk()->assertSeeText('Woven satin neck label');

    $this->get(route('vendor.catalog.create'))->assertOk();

    $this->get(route('vendor.catalog.show', $listing->id))->assertOk();

    $this->get(route('vendor.catalog.edit', $listing->id))->assertOk();
});

it('hides another vendor\'s product', function () {
    $listing = $this->createPendingListing();

    $this->actingAs($this->createVendorUser([], VendorStatus::ACTIVE), 'vendor')
        ->get(route('vendor.catalog.show', $listing->id))
        ->assertNotFound();
});

// ============================================================================
// Drafts And Submission
// ============================================================================

it('saves a draft only the vendor can see', function () {
    $listing = $this->createPendingListing(null, ['action' => 'draft']);

    expect($listing->status)->toBe(ProductStatus::DRAFT)
        ->and($listing->photos)->toHaveCount(1)
        ->and($listing->tiers())->toBe([['qty' => 1000, 'price' => 2.0], ['qty' => 5000, 'price' => 1.6]]);

    Storage::disk('public')->assertExists($listing->photos[0]);
});

it('submits a product for approval', function () {
    $listing = $this->createPendingListing();

    expect($listing->status)->toBe(ProductStatus::PENDING)
        ->and($listing->submitted_at)->not->toBeNull();
});

it('keeps a product without photos as a draft', function () {
    $listing = $this->createPendingListing(null, ['photos' => []]);

    expect($listing->status)->toBe(ProductStatus::DRAFT);
});

it('validates the price tiers', function (array $tiers, int $moq) {
    $user = $this->createVendorUser([], VendorStatus::ACTIVE);

    $this->actingAs($user, 'vendor')
        ->post(route('vendor.catalog.store'), $this->listingPayload(['moq' => $moq, 'tiers' => $tiers]))
        ->assertSessionHasErrors('tiers');
})->with([
    'first tier is not the moq' => [[['qty' => 500, 'price' => 2]], 1000],
    'price rises with quantity' => [[['qty' => 1000, 'price' => 2], ['qty' => 5000, 'price' => 3]], 1000],
    'duplicate quantity' => [[['qty' => 1000, 'price' => 2], ['qty' => 1000, 'price' => 1.5]], 1000],
]);

it('refuses to edit a product under review', function () {
    $listing = $this->createPendingListing();

    $this->get(route('vendor.catalog.edit', $listing->id))->assertRedirect(route('vendor.catalog.show', $listing->id));
});

// ============================================================================
// Admin Review And Publishing
// ============================================================================

it('publishes an approved product to the storefront with its tiers, stock and photo', function () {
    $listing = $this->createLiveListing();

    $product = $listing->product;

    expect($product)->not->toBeNull()
        ->and($product->sku)->toBe('v'.$listing->vendor_id.'-wnl-40')
        ->and($product->name)->toBe('Woven satin neck label')
        ->and((float) $product->price)->toBe(2.0)
        ->and((bool) $product->status)->toBeTrue()
        ->and($product->inventories->sum('qty'))->toBe(20000)
        ->and($product->inventories->first()->vendor_id)->toBe($listing->vendor_id)
        ->and($product->images)->toHaveCount(1)
        ->and($product->customer_group_prices->pluck('qty')->all())->toBe([5000]);

    Notification::assertSentTo($listing->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'product-approve');
});

it('asks for a revision or rejects with a reason', function (string $decision, ProductStatus $status) {
    $listing = $this->createPendingListing();

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.products.decide', $listing->id), ['decision' => $decision])
        ->assertSessionHasErrors('note');

    $this->post(route('admin.marketplace.products.decide', $listing->id), [
        'decision' => $decision,
        'note' => 'Photo shows 35 mm, spec says 40 mm',
    ]);

    expect($listing->fresh())
        ->status->toBe($status)
        ->review_note->toBe('Photo shows 35 mm, spec says 40 mm')
        ->product_id->toBeNull();
})->with([
    'revision' => ['revision', ProductStatus::REVISION],
    'reject' => ['reject', ProductStatus::REJECTED],
]);

it('lists pending products in the admin queue', function () {
    $listing = $this->createPendingListing();

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.products.index'))->assertOk()->assertSeeText('Woven satin neck label');

    $this->get(route('admin.marketplace.products.view', $listing->id))->assertOk();
});

it('resubmits a rejected product after Edit Spec', function () {
    $listing = $this->createPendingListing();

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.products.decide', $listing->id), ['decision' => 'reject', 'note' => 'Blurry photo']);

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->put(route('vendor.catalog.update', $listing->id), $this->listingPayload(['photos' => [], 'size' => '40 x 25 mm']))
        ->assertRedirect(route('vendor.catalog.show', $listing->id));

    expect($listing->fresh())
        ->status->toBe(ProductStatus::PENDING)
        ->size->toBe('40 x 25 mm');
});

// ============================================================================
// Live Products
// ============================================================================

it('pauses and resumes a live product', function () {
    $listing = $this->createLiveListing();

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->post(route('vendor.catalog.pause', $listing->id))->assertSessionHas('success');

    expect($listing->fresh()->status)->toBe(ProductStatus::PAUSED)
        ->and((bool) $listing->product->fresh()->status)->toBeFalse();

    $this->post(route('vendor.catalog.resume', $listing->id))->assertSessionHas('success');

    expect((bool) $listing->product->fresh()->status)->toBeTrue();
});

it('restocks a live product on the storefront', function () {
    $listing = $this->createLiveListing();

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->post(route('vendor.catalog.restock', $listing->id), ['stock' => 0])
        ->assertSessionHas('success');

    expect($listing->product->fresh()->inventories->sum('qty'))->toBe(0)
        ->and($listing->product->fresh()->isSaleable())->toBeFalse();
});

it('keeps the live version visible while edits are reviewed', function () {
    $listing = $this->createLiveListing();

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->put(route('vendor.catalog.update', $listing->id), $this->listingPayload(['action' => 'draft', 'photos' => []]))
        ->assertSessionHas('error');

    $this->put(route('vendor.catalog.update', $listing->id), $this->listingPayload(['photos' => [], 'name' => 'Woven neck label v2']));

    expect($listing->fresh()->status)->toBe(ProductStatus::PENDING)
        ->and($listing->product->fresh()->name)->toBe('Woven satin neck label')
        ->and((bool) $listing->product->fresh()->status)->toBeTrue();

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.products.decide', $listing->id), ['decision' => 'approve'])->assertSessionHas('success');

    expect($listing->product->fresh()->name)->toBe('Woven neck label v2');
});

it('deletes a draft but not a product that has been live', function () {
    $draft = $this->createPendingListing(null, ['action' => 'draft']);

    $this->delete(route('vendor.catalog.destroy', $draft->id))->assertRedirect(route('vendor.catalog.index'));

    expect(VendorProduct::find($draft->id))->toBeNull();

    $live = $this->createLiveListing();

    $this->actingAs($live->vendor->owner, 'vendor')
        ->delete(route('vendor.catalog.destroy', $live->id))
        ->assertSessionHas('error');
});

// ============================================================================
// Certificates And Stock Alerts
// ============================================================================

it('hides a product when its required certificate expires and shows it after renewal', function () {
    $user = $this->createVendorUser([], VendorStatus::ACTIVE);

    $certificate = $user->vendor->certificates()->create([
        'type' => 'oeko_tex',
        'number' => 'OT-1',
        'issued_on' => now()->subYear(),
        'expires_on' => now()->addMonth(),
        'path' => 'x.pdf',
        'original_name' => 'x.pdf',
        'status' => 'verified',
    ]);

    $listing = $this->createLiveListing($user, ['required_certificate' => 'oeko_tex']);

    expect($listing->is_hidden)->toBeFalse();

    $certificate->update(['expires_on' => now()->subDay()]);

    $this->artisan('marketplace:certificates:check')->assertSuccessful();

    expect($listing->fresh()->is_hidden)->toBeTrue()
        ->and((bool) $listing->product->fresh()->status)->toBeFalse();

    $certificate->update(['expires_on' => now()->addYear(), 'status' => 'pending']);

    $this->post(route('admin.marketplace.vendors.certificates.review', [$user->vendor_id, $certificate->id]), ['status' => 'verified']);

    expect($listing->fresh()->is_hidden)->toBeFalse()
        ->and((bool) $listing->product->fresh()->status)->toBeTrue();
});

it('publishes a product hidden when its required certificate is missing', function () {
    $listing = $this->createLiveListing(null, ['required_certificate' => 'gots']);

    expect($listing->is_hidden)->toBeTrue()
        ->and((bool) $listing->product->status)->toBeFalse();
});

it('alerts the vendor once about low stock', function () {
    $listing = $this->createLiveListing();

    $listing->update(['stock' => 100]);

    $this->artisan('marketplace:stock:check')->assertSuccessful();

    $this->artisan('marketplace:stock:check')->assertSuccessful();

    Notification::assertSentToTimes($listing->vendor->owner, VendorUpdate::class, 2);

    expect($listing->fresh()->low_stock_notified_at)->not->toBeNull();
});

it('shows low stock and live counts on the dashboard', function () {
    $listing = $this->createLiveListing();

    $listing->update(['stock' => 10]);

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->get(route('vendor.dashboard.index'))
        ->assertOk()
        ->assertSeeText(trans('marketplace::app.vendor.dashboard.actions.low-stock', ['product' => $listing->name]));
});

// ============================================================================
// Minimum Order Quantity
// ============================================================================

it('refuses to add fewer than the MOQ to the cart', function () {
    $listing = $this->createLiveListing();

    $this->actingAs(Customer::factory()->create(), 'customer');

    $this->postJson(route('shop.api.checkout.cart.store'), [
        'product_id' => $listing->product_id,
        'quantity' => 10,
    ])->assertStatus(400)->assertJsonFragment([
        'message' => trans('marketplace::app.shop.below-moq', ['moq' => '1,000']),
    ]);

    $this->postJson(route('shop.api.checkout.cart.store'), [
        'product_id' => $listing->product_id,
        'quantity' => 1000,
    ])->assertOk();
});
