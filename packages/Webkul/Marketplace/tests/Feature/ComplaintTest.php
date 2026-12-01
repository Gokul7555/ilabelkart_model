<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\Complaint;
use Webkul\Marketplace\Models\Payout;
use Webkul\Marketplace\Models\SettlementLine;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Notifications\AdminUpdate;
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
function complaintListing(): VendorProduct
{
    $user = test()->createVendorUser([], VendorStatus::ACTIVE);

    test()->completeOnboarding($user);

    $user->vendor->bankAccount->update(['status' => ReviewStatus::VERIFIED]);

    return test()->createLiveListing($user);
}

/**
 * Deliver an order for the listing, signed in as its buyer, optionally invoiced (paid) first.
 */
function deliveredForBuyer(VendorProduct $listing, int $qty = 5000, bool $paid = false): SubOrder
{
    $order = test()->placeMarketplaceOrder([[$listing, $qty]]);

    if ($paid) {
        test()->invoiceOrder($order);
    }

    $subOrder = SubOrder::where('order_id', $order->id)->firstOrFail();

    $manager = app(SubOrderManager::class);

    $manager->accept($subOrder);

    $manager->dispatch($subOrder, ['courier' => 'Delhivery', 'awb_number' => 'AWB1', 'packages' => 1, 'invoice_number' => 'INV1']);

    $manager->markDelivered($subOrder);

    return $subOrder->fresh();
}

/**
 * Raise an issue on the sub-order as the signed-in buyer.
 */
function raiseIssue(SubOrder $subOrder, array $overrides = []): TestResponse
{
    return test()->post(route('marketplace.shop.complaints.store', $subOrder->id), array_merge([
        'reason' => 'short_quantity',
        'requested_resolution' => 'refund',
        'affected_qty' => 500,
        'description' => 'Box had 4,500 labels instead of 5,000.',
        'photos' => [UploadedFile::fake()->image('box.jpg')],
    ], $overrides));
}

// ============================================================================
// Raising
// ============================================================================

it('lets the buyer raise an issue within the return window and alerts the vendor and team', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    raiseIssue($subOrder, ['photos' => []])->assertSessionHasErrors('photos');

    raiseIssue($subOrder)->assertSessionHas('success');

    $complaint = Complaint::where('sub_order_id', $subOrder->id)->firstOrFail();

    expect($complaint->status)->toBe(ComplaintStatus::RAISED)
        ->and($complaint->photos)->toHaveCount(1)
        ->and($complaint->respond_by->diffInHours(now()->addHours(48)) < 1)->toBeTrue();

    Storage::disk('local')->assertExists($complaint->photos[0]);

    Notification::assertSentTo($listing->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'complaint-raised');

    Notification::assertSentOnDemand(AdminUpdate::class, fn ($notification) => $notification->event === 'complaint-raised');

    raiseIssue($subOrder)->assertSessionHas('error');

    $this->get(route('marketplace.shop.complaints.photo', [$complaint->id, 0]))->assertOk();
});

it('refuses an issue after the return window or before delivery', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    $this->travel(8)->days();

    raiseIssue($subOrder)->assertSessionHas('error');

    $pending = SubOrder::where('order_id', $this->placeMarketplaceOrder([[$listing, 1000]])->id)->firstOrFail();

    raiseIssue($pending, ['affected_qty' => 10])->assertSessionHas('error');

    expect(Complaint::where('vendor_id', $listing->vendor_id)->count())->toBe(0);
});

// ============================================================================
// Vendor Response
// ============================================================================

it('refunds a paid buyer through the order and deducts it from the vendor payout', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 1);

    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing, 5000, true);

    raiseIssue($subOrder);

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->get(route('vendor.complaints.show', $complaint->id))->assertOk()->assertSeeText('800');

    $this->post(route('vendor.complaints.accept', $complaint->id), ['resolution' => 'refund', 'amount' => 999999])->assertSessionHas('error');

    $this->post(route('vendor.complaints.accept', $complaint->id), ['resolution' => 'refund', 'amount' => 800])->assertSessionHas('success');

    $complaint->refresh();

    expect($complaint->status)->toBe(ComplaintStatus::RESOLVED)
        ->and($complaint->refund_status)->toBe('refunded')
        ->and((float) $subOrder->order->fresh()->base_grand_total_refunded)->toBe(800.0)
        ->and((float) SettlementLine::firstWhere('complaint_id', $complaint->id)->net_amount)->toBe(-800.0);

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'complaint-refund');

    $this->travel(2)->days();

    $this->artisan('marketplace:settlements:run', ['--cycle' => true]);

    $payout = Payout::firstWhere('vendor_id', $listing->vendor_id);

    expect((float) $payout->gross_amount)->toBe(8000.0)
        ->and((float) $payout->net_amount)->toBe(7120.0 - 800.0);
});

it('holds the payout while an issue is open', function () {
    $this->setConfig('marketplace.settings.payouts.return_window_days', 1);

    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    raiseIssue($subOrder);

    $this->travel(2)->days();

    $this->artisan('marketplace:settlements:run');

    expect($subOrder->settlementLine()->exists())->toBeFalse();

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->post(route('vendor.complaints.accept', $complaint->id), ['resolution' => 'reprint'])
        ->assertSessionHas('success');

    $this->artisan('marketplace:settlements:run');

    expect($subOrder->settlementLine()->exists())->toBeTrue();
});

it('records a reprint and its tracking', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    raiseIssue($subOrder, ['requested_resolution' => 'reprint', 'reason' => 'print_quality']);

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->post(route('vendor.complaints.reprint', $complaint->id), ['courier' => 'DTDC', 'awb' => 'D1'])->assertSessionHas('error');

    $this->post(route('vendor.complaints.accept', $complaint->id), ['resolution' => 'reprint']);

    $this->post(route('vendor.complaints.reprint', $complaint->id), ['courier' => 'DTDC', 'awb' => 'D123'])->assertSessionHas('success');

    expect($complaint->fresh())
        ->resolution->toBe('reprint')
        ->reprint_awb->toBe('D123')
        ->refund_amount->toEqual(0);

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'reprint-dispatched');

    expect(SettlementLine::whereNotNull('complaint_id')->where('vendor_id', $listing->vendor_id)->exists())->toBeFalse();
});

// ============================================================================
// Disputes
// ============================================================================

it('sends a disputed issue to the team, who can close it without refund', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    raiseIssue($subOrder);

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->post(route('vendor.complaints.dispute', $complaint->id))->assertSessionHasErrors('note');

    $this->post(route('vendor.complaints.dispute', $complaint->id), ['note' => 'Dispatch video shows 5,000 pcs.'])->assertSessionHas('success');

    expect($complaint->fresh()->status)->toBe(ComplaintStatus::DISPUTED);

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.complaints.index'))->assertOk()->assertSeeText($complaint->reference);

    $this->get(route('admin.marketplace.complaints.view', $complaint->id))->assertOk()->assertSeeText('Dispatch video shows 5,000 pcs.');

    $this->get(route('admin.marketplace.complaints.photo', [$complaint->id, 0]))->assertOk();

    $this->post(route('admin.marketplace.complaints.decide', $complaint->id), ['decision' => 'reject'])->assertSessionHasErrors('note');

    $this->post(route('admin.marketplace.complaints.decide', $complaint->id), ['decision' => 'reject', 'note' => 'Video confirms full quantity.'])->assertSessionHas('success');

    expect($complaint->fresh())
        ->status->toBe(ComplaintStatus::REJECTED)
        ->resolved_by->toBe('admin');

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'complaint-rejected');
});

it('lets the team refund an unpaid order manually after a dispute', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    raiseIssue($subOrder);

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->travel(49)->hours();

    $this->artisan('marketplace:orders:deadlines')->assertSuccessful();

    expect($complaint->fresh())
        ->status->toBe(ComplaintStatus::DISPUTED)
        ->escalated_by->toBe('system');

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.complaints.decide', $complaint->id), ['decision' => 'refund', 'amount' => 400, 'note' => 'Partly short.'])->assertSessionHas('success');

    expect($complaint->fresh()->refund_status)->toBe('due');

    $this->post(route('admin.marketplace.complaints.refunded', $complaint->id))->assertSessionHas('success');

    expect($complaint->fresh()->refund_status)->toBe('refunded');
});

// ============================================================================
// Screens And Access
// ============================================================================

it('shows the issue form and status on the buyer order page and hides others\' issues', function () {
    $listing = complaintListing();

    $subOrder = deliveredForBuyer($listing);

    $this->get(route('shop.customers.account.orders.view', $subOrder->order_id))
        ->assertOk()
        ->assertSeeText(trans('marketplace::app.shop.raise-issue'));

    raiseIssue($subOrder);

    $complaint = Complaint::firstWhere('sub_order_id', $subOrder->id);

    $this->get(route('shop.customers.account.orders.view', $subOrder->order_id))->assertOk()->assertSeeText($complaint->reference);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->get(route('vendor.complaints.index'))->assertOk()->assertSeeText($complaint->reference);

    $this->get(route('vendor.dashboard.index'))->assertOk()->assertSeeText(trans('marketplace::app.vendor.dashboard.actions.complaint', ['reference' => $complaint->reference]));

    $this->actingAs($this->createVendorUser([], VendorStatus::ACTIVE), 'vendor')
        ->get(route('vendor.complaints.show', $complaint->id))
        ->assertNotFound();
});

// ============================================================================
// Refund Stock
// ============================================================================

it('keeps other buyers\' reservations when a rejected order is refunded', function () {
    $listing = complaintListing();

    $awaiting = SubOrder::where('order_id', $this->placeMarketplaceOrder([[$listing, 1000]])->id)->firstOrFail();

    $order = $this->placeMarketplaceOrder([[$listing, 2000]]);

    $this->invoiceOrder($order);

    $rejected = SubOrder::where('order_id', $order->id)->firstOrFail();

    app(SubOrderManager::class)->reject($rejected, 'no_stock', null, 'vendor');

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.orders.refund', $rejected->id))->assertSessionHas('success');

    $product = $listing->product->fresh();

    expect((int) $product->ordered_inventories->sum('qty'))->toBe(1000)
        ->and($awaiting->fresh()->status->value)->toBe('awaiting');

    $this->artisan('marketplace:integrity')->assertSuccessful();
});
