<?php

use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Marketplace\Enums\PayoutStatus;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\CommissionRule;
use Webkul\Marketplace\Models\Payout;
use Webkul\Marketplace\Models\SettlementLine;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Notifications\BuyerUpdate;
use Webkul\Marketplace\Notifications\VendorUpdate;
use Webkul\Marketplace\Services\SubOrderManager;

beforeEach(function () {
    Storage::fake('public');

    Storage::fake('local');

    Notification::fake();
});

/**
 * A live listing whose vendor has a verified bank account.
 */
function payableListing(array $overrides = []): VendorProduct
{
    $user = test()->createVendorUser([], VendorStatus::ACTIVE);

    test()->completeOnboarding($user);

    $user->vendor->bankAccount->update(['status' => ReviewStatus::VERIFIED]);

    return test()->createLiveListing($user, $overrides);
}

// ============================================================================
// Eligibility And Calculation
// ============================================================================

it('makes a delivered order eligible only after the return window, net of 10% commission and 1% TDS', function () {
    $listing = payableListing();

    $subOrder = $this->deliveredSubOrder($listing, 5000);

    expect((float) $subOrder->base_grand_total)->toBe(8000.0);

    $this->artisan('marketplace:settlements:run')->assertSuccessful();

    expect(SettlementLine::where('sub_order_id', $subOrder->id)->exists())->toBeFalse();

    $this->travel(8)->days();

    $this->artisan('marketplace:settlements:run')->assertSuccessful();

    $line = SettlementLine::where('sub_order_id', $subOrder->id)->firstOrFail();

    expect((float) $line->gross_amount)->toBe(8000.0)
        ->and((float) $line->commission_amount)->toBe(800.0)
        ->and((float) $line->tds_amount)->toBe(80.0)
        ->and((float) $line->net_amount)->toBe(7120.0);
});

it('uses the configured return window and rates', function () {
    $this->setConfig([
        'marketplace.settings.commission.default_rate' => 5,
        'marketplace.settings.commission.tds_rate' => 0,
        'marketplace.settings.payouts.return_window_days' => 0,
    ]);

    $subOrder = $this->deliveredSubOrder(payableListing(), 1000);

    $this->artisan('marketplace:settlements:run')->assertSuccessful();

    expect((float) $subOrder->settlementLine->commission_amount)->toBe(100.0)
        ->and((float) $subOrder->settlementLine->tds_amount)->toBe(0.0);
});

it('prefers the vendor rate over the category rate over the default', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 0);

    $listing = payableListing(['category_id' => core()->getDefaultChannel()->root_category_id]);

    CommissionRule::create(['category_id' => $listing->category_id, 'rate' => 7.5]);

    $first = $this->deliveredSubOrder($listing, 1000);

    $this->artisan('marketplace:settlements:run');

    expect((float) $first->settlementLine->commission_rate)->toBe(7.5);

    $listing->vendor->update(['commission_rate' => 3]);

    $second = $this->deliveredSubOrder($listing->fresh(), 1000);

    $this->artisan('marketplace:settlements:run');

    expect((float) $second->settlementLine->commission_rate)->toBe(3.0);
});

// ============================================================================
// Payout Cycle
// ============================================================================

it('runs a payout through release, UTR and paid', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 0);

    $listing = payableListing();

    $this->deliveredSubOrder($listing, 1000);

    $this->deliveredSubOrder($listing, 2000);

    $this->artisan('marketplace:settlements:run', ['--cycle' => true])->assertSuccessful();

    $payout = Payout::where('vendor_id', $listing->vendor_id)->firstOrFail();

    expect($payout->status)->toBe(PayoutStatus::IN_CYCLE)
        ->and($payout->line_count)->toBe(2)
        ->and((float) $payout->gross_amount)->toBe(6000.0)
        ->and((float) $payout->net_amount)->toBe(5340.0)
        ->and($payout->bank_account_last4)->toBe('9012');

    $admin = $this->loginAsAdmin();

    $this->post(route('admin.marketplace.payouts.paid', $payout->id), ['utr_number' => 'HDFCN52026113012345'])->assertSessionHas('error');

    $this->post(route('admin.marketplace.payouts.release', $payout->id))->assertSessionHas('success');

    $this->post(route('admin.marketplace.payouts.paid', $payout->id), ['utr_number' => 'bad'])->assertSessionHasErrors('utr_number');

    $this->post(route('admin.marketplace.payouts.paid', $payout->id), ['utr_number' => 'hdfcn52026113012345'])->assertSessionHas('success');

    expect($payout->fresh())
        ->status->toBe(PayoutStatus::PAID)
        ->utr_number->toBe('HDFCN52026113012345')
        ->paid_by->toBe($admin->id);

    Notification::assertSentTo($listing->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'payout-paid');

    $this->artisan('marketplace:settlements:run', ['--cycle' => true]);

    expect(Payout::where('vendor_id', $listing->vendor_id)->count())->toBe(1);
});

it('holds the payout of a vendor without a verified bank account', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 0);

    $listing = payableListing();

    $listing->vendor->bankAccount->update(['status' => ReviewStatus::PENDING]);

    $this->deliveredSubOrder($listing, 1000);

    $this->artisan('marketplace:settlements:run', ['--cycle' => true]);

    $payout = Payout::where('vendor_id', $listing->vendor_id)->firstOrFail();

    expect($payout->status)->toBe(PayoutStatus::ON_HOLD);

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.payouts.resume', $payout->id))->assertSessionHas('success');

    $this->post(route('admin.marketplace.payouts.release', $payout->id))->assertSessionHas('error');

    $this->post(route('admin.marketplace.payouts.hold', $payout->id), ['reason' => 'Bank details changed'])->assertSessionHas('success');

    expect($payout->fresh()->hold_reason)->toBe('Bank details changed');
});

it('includes adjustments and carries forward a vendor whose total is not positive', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 0);

    $listing = payableListing();

    $this->deliveredSubOrder($listing, 1000);

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.payouts.adjustments.store'), [
        'vendor_id' => $listing->vendor_id,
        'amount' => -2000,
        'description' => 'Refund after delivery for 1001-A',
    ])->assertSessionHas('success');

    $this->post(route('admin.marketplace.payouts.run_cycle'))->assertSessionHas('success');

    expect(Payout::where('vendor_id', $listing->vendor_id)->exists())->toBeFalse();

    $this->post(route('admin.marketplace.payouts.adjustments.store'), [
        'vendor_id' => $listing->vendor_id,
        'amount' => 500,
        'description' => 'Goodwill credit',
    ]);

    $this->post(route('admin.marketplace.payouts.run_cycle'));

    $payout = Payout::where('vendor_id', $listing->vendor_id)->firstOrFail();

    expect((float) $payout->adjustment_amount)->toBe(-1500.0)
        ->and((float) $payout->net_amount)->toBe(280.0)
        ->and($payout->line_count)->toBe(3);
});

// ============================================================================
// Refunds
// ============================================================================

it('issues a Bagisto refund for a paid sub-order the vendor rejected', function () {
    $listing = payableListing();

    $order = $this->placeMarketplaceOrder([[$listing, 1000]]);

    $this->invoiceOrder($order);

    $subOrder = SubOrder::where('order_id', $order->id)->firstOrFail();

    app(SubOrderManager::class)->reject($subOrder, 'no_stock', null, 'vendor');

    expect($subOrder->fresh()->refund_status)->toBe('due');

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.orders.refund', $subOrder->id))->assertSessionHas('success');

    $subOrder->refresh();

    expect($subOrder->refund_status)->toBe('refunded')
        ->and($subOrder->refund_id)->not->toBeNull()
        ->and((float) $order->fresh()->base_grand_total_refunded)->toBe(2000.0);

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'refunded');

    $this->post(route('admin.marketplace.orders.refund', $subOrder->id))->assertSessionHas('error');
});

// ============================================================================
// Screens
// ============================================================================

it('renders the vendor and admin settlement screens and the statement', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 0);

    $listing = payableListing();

    $this->deliveredSubOrder($listing, 1000);

    $this->artisan('marketplace:settlements:run', ['--cycle' => true]);

    $payout = Payout::where('vendor_id', $listing->vendor_id)->firstOrFail();

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->get(route('vendor.settlements.index'))->assertOk()->assertSeeText($payout->reference);

    $this->get(route('vendor.settlements.show', $payout->id))->assertOk();

    $csv = $this->get(route('vendor.settlements.statement', $payout->id))->assertOk()->streamedContent();

    expect($csv)->toContain('Sub-order')->toContain('1780');

    $this->actingAs($this->createVendorUser([], VendorStatus::ACTIVE), 'vendor')
        ->get(route('vendor.settlements.show', $payout->id))
        ->assertNotFound();

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.payouts.index'))->assertOk();

    $this->get(route('admin.marketplace.payouts.view', $payout->id))->assertOk()->assertSeeText($payout->reference);

    $this->get(route('admin.marketplace.commission.index'))->assertOk();

    $this->get(route('admin.configuration.index', ['slug' => 'marketplace', 'slug2' => 'settings']))
        ->assertOk()
        ->assertSee(trans('marketplace::app.configuration.commission.default-rate'), false)
        ->assertSee(trans('marketplace::app.configuration.payouts.return-window'), false);
});

it('lets an admin set category and vendor commission rates', function () {
    $user = $this->createVendorUser([], VendorStatus::ACTIVE);

    $this->loginAsAdmin();

    $categoryId = core()->getDefaultChannel()->root_category_id;

    $this->post(route('admin.marketplace.commission.rules.store'), ['category_id' => $categoryId, 'rate' => 12])->assertSessionHas('success');

    $this->post(route('admin.marketplace.commission.rules.store'), ['category_id' => $categoryId, 'rate' => 11])->assertSessionHas('success');

    expect(CommissionRule::where('category_id', $categoryId)->value('rate'))->toEqual(11);

    $this->put(route('admin.marketplace.commission.vendors.update', $user->vendor_id), ['commission_rate' => 6])->assertSessionHas('success');

    expect((float) $user->vendor->fresh()->commission_rate)->toBe(6.0);

    $this->put(route('admin.marketplace.commission.vendors.update', $user->vendor_id), ['commission_rate' => ''])->assertSessionHas('success');

    expect($user->vendor->fresh()->commission_rate)->toBeNull();
});

// ============================================================================
// Integrity
// ============================================================================

it('detects and fixes stock drift', function () {
    $listing = payableListing();

    $this->artisan('marketplace:integrity')->assertSuccessful();

    $listing->update(['stock' => 12345]);

    $this->artisan('marketplace:integrity')->assertFailed();

    $this->artisan('marketplace:integrity', ['--fix' => true]);

    $this->artisan('marketplace:integrity')->assertSuccessful();

    expect((int) $listing->product->fresh()->inventories->sum('qty'))->toBe(12345);
});
