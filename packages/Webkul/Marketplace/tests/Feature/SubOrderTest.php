<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Notifications\BuyerUpdate;
use Webkul\Marketplace\Notifications\VendorUpdate;
use Webkul\Sales\Models\Order;

beforeEach(function () {
    Storage::fake('public');

    Storage::fake('local');

    Notification::fake();
});

/**
 * The quantity buyers can still order of the listing's storefront product.
 */
function saleableQty(VendorProduct $listing): int
{
    $product = $listing->product->fresh();

    return (int) $product->inventories->sum('qty') - (int) $product->ordered_inventories->sum('qty');
}

/**
 * Place an order for one live listing and return its single sub-order.
 */
function orderOne(VendorProduct $listing, int $qty = 1000): SubOrder
{
    $order = test()->placeMarketplaceOrder([[$listing, $qty]]);

    return SubOrder::where('order_id', $order->id)->firstOrFail();
}

// ============================================================================
// Splitting
// ============================================================================

it('splits an order into one sub-order per vendor and reserves the stock', function () {
    $first = $this->createLiveListing();

    $second = $this->createLiveListing(null, ['sku' => 'HT-90', 'name' => 'Kraft hang tag', 'moq' => 2000, 'tiers' => [['qty' => 2000, 'price' => '3.00']]]);

    $order = $this->placeMarketplaceOrder([[$first, 1000], [$second, 2000]]);

    $subOrders = SubOrder::where('order_id', $order->id)->with('items')->orderBy('id')->get();

    expect($subOrders)->toHaveCount(2)
        ->and($subOrders->pluck('vendor_id')->all())->toBe([$first->vendor_id, $second->vendor_id])
        ->and($subOrders[0]->increment_id)->toBe($order->increment_id.'-A')
        ->and($subOrders[0]->status)->toBe(SubOrderStatus::AWAITING)
        ->and($subOrders[0]->items->first()->qty)->toBe(1000)
        ->and((float) $subOrders[0]->base_sub_total)->toBe(2000.0)
        ->and((float) $subOrders[1]->base_sub_total)->toBe(6000.0)
        ->and($subOrders[0]->accept_by->diffInHours(now()->addHours(48)) < 1)->toBeTrue()
        ->and(saleableQty($first))->toBe(19000)
        ->and($first->fresh()->stock)->toBe(20000);

    Notification::assertSentTo($first->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'new-order');
});

// ============================================================================
// Accept And Reject
// ============================================================================

it('accepts a sub-order, taking stock and setting the promised date', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->post(route('vendor.orders.accept', $subOrder->id))
        ->assertSessionHas('success');

    $subOrder->refresh();

    expect($subOrder->status)->toBe(SubOrderStatus::ACCEPTED)
        ->and($subOrder->promised_by->isSameDay(now()->addDays(7)))->toBeTrue()
        ->and($listing->fresh()->stock)->toBe(19000)
        ->and(saleableQty($listing))->toBe(19000)
        ->and($subOrder->order->fresh()->status)->toBe(Order::STATUS_PROCESSING);

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'accepted');
});

it('rejects a sub-order, releasing the reservation and cancelling the order lines', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->post(route('vendor.orders.reject', $subOrder->id), ['reason' => 'other'])->assertSessionHasErrors('note');

    $this->post(route('vendor.orders.reject', $subOrder->id), ['reason' => 'no_stock'])->assertSessionHas('success');

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::REJECTED)
        ->rejected_by->toBe('vendor')
        ->and(saleableQty($listing))->toBe(20000)
        ->and($subOrder->order->fresh()->status)->toBe(Order::STATUS_CANCELED);

    $this->post(route('vendor.orders.accept', $subOrder->id))->assertSessionHas('error');
});

it('auto-rejects sub-orders not accepted within 48 hours', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->travel(49)->hours();

    $this->artisan('marketplace:orders:deadlines')->assertSuccessful();

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::REJECTED)
        ->rejected_by->toBe('system')
        ->rejection_reason->toBe('auto_timeout');

    Notification::assertSentTo($listing->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'auto-rejected');
});

// ============================================================================
// Fulfilment
// ============================================================================

it('flags an accepted sub-order late once the promised date passes', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->actingAs($listing->vendor->owner, 'vendor')->post(route('vendor.orders.accept', $subOrder->id));

    $this->travel(8)->days();

    $this->artisan('marketplace:orders:deadlines')->assertSuccessful();

    $this->artisan('marketplace:orders:deadlines')->assertSuccessful();

    expect($subOrder->fresh()->is_late)->toBeTrue();

    expect(Notification::sent($listing->vendor->owner, VendorUpdate::class)->filter(fn ($notification) => $notification->event === 'late-dispatch'))->toHaveCount(1);
});

it('runs production, dispatch and buyer-confirmed delivery to completion', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $buyer = auth()->guard('customer')->user();

    $this->actingAs($listing->vendor->owner, 'vendor');

    $dispatch = [
        'courier' => 'Delhivery',
        'awb_number' => 'DL123456789IN',
        'packages' => 2,
        'invoice_number' => 'NL/24-25/0042',
    ];

    $this->post(route('vendor.orders.dispatch', $subOrder->id), $dispatch)->assertSessionHas('error');

    $this->post(route('vendor.orders.accept', $subOrder->id));

    $this->post(route('vendor.orders.production', $subOrder->id))->assertSessionHas('success');

    $this->post(route('vendor.orders.dispatch', $subOrder->id), ['courier' => 'Delhivery'])->assertSessionHasErrors(['awb_number', 'invoice_number']);

    $this->post(route('vendor.orders.dispatch', $subOrder->id), array_merge($dispatch, [
        'invoice' => UploadedFile::fake()->create('invoice.pdf', 40, 'application/pdf'),
    ]))->assertSessionHas('success');

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::DISPATCHED)
        ->awb_number->toBe('DL123456789IN')
        ->invoice_path->not->toBeNull();

    Notification::assertSentOnDemand(BuyerUpdate::class, fn ($notification) => $notification->event === 'dispatched');

    $this->actingAs($buyer, 'customer');

    $this->get(route('marketplace.shop.sub_orders.invoice', $subOrder->id))->assertOk();

    $this->post(route('marketplace.shop.sub_orders.delivered', $subOrder->id))->assertSessionHas('success');

    expect($subOrder->fresh()->status)->toBe(SubOrderStatus::DELIVERED)
        ->and($subOrder->order->fresh()->status)->toBe(Order::STATUS_COMPLETED);
});

// ============================================================================
// Buyer Cancellation
// ============================================================================

it('lets the buyer cancel before acceptance for a full refund', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->post(route('marketplace.shop.sub_orders.cancel', $subOrder->id))->assertSessionHas('success');

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::CANCELLED)
        ->cancelled_by->toBe('buyer')
        ->and(saleableQty($listing))->toBe(20000);
});

it('cancels awaiting sub-orders when the buyer cancels the whole order in the shop', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->post(route('shop.customers.account.orders.cancel', $subOrder->order_id))->assertSessionHas('success');

    expect($subOrder->fresh()->status)->toBe(SubOrderStatus::CANCELLED)
        ->and(saleableQty($listing))->toBe(20000);
});

it('only allows a cancellation request after acceptance, which the vendor can approve', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $buyer = auth()->guard('customer')->user();

    $this->actingAs($listing->vendor->owner, 'vendor')->post(route('vendor.orders.accept', $subOrder->id));

    $this->actingAs($buyer, 'customer');

    $this->post(route('shop.customers.account.orders.cancel', $subOrder->order_id))
        ->assertSessionHas('error', trans('marketplace::app.orders.errors.already-accepted'));

    $this->post(route('marketplace.shop.sub_orders.cancel', $subOrder->id))->assertSessionHas('error');

    $this->post(route('marketplace.shop.sub_orders.cancellation', $subOrder->id), ['reason' => 'Ordered the wrong size'])
        ->assertSessionHas('success');

    expect($subOrder->fresh()->hasOpenCancelRequest())->toBeTrue();

    $this->actingAs($listing->vendor->owner, 'vendor')
        ->post(route('vendor.orders.cancellation.approve', $subOrder->id))
        ->assertSessionHas('success');

    expect($subOrder->fresh()->status)->toBe(SubOrderStatus::CANCELLED)
        ->and($listing->fresh()->stock)->toBe(20000)
        ->and(saleableQty($listing))->toBe(20000);
});

it('lets the vendor decline a cancellation request', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $buyer = auth()->guard('customer')->user();

    $this->actingAs($listing->vendor->owner, 'vendor')->post(route('vendor.orders.accept', $subOrder->id));

    $this->actingAs($buyer, 'customer')->post(route('marketplace.shop.sub_orders.cancellation', $subOrder->id), ['reason' => 'Changed my mind']);

    $this->actingAs($listing->vendor->owner, 'vendor')->post(route('vendor.orders.cancellation.decline', $subOrder->id))->assertSessionHas('success');

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::ACCEPTED)
        ->cancel_requested_at->toBeNull();
});

// ============================================================================
// Screens And Access
// ============================================================================

it('renders the vendor, admin and buyer order screens', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->get(route('shop.customers.account.orders.view', $subOrder->order_id))
        ->assertOk()
        ->assertSeeText($subOrder->increment_id);

    $this->actingAs($listing->vendor->owner, 'vendor');

    $this->get(route('vendor.orders.index'))->assertOk()->assertSeeText($subOrder->increment_id);

    $this->get(route('vendor.orders.show', $subOrder->id))->assertOk()->assertSeeText(trans('marketplace::app.orders.accept'));

    $this->get(route('vendor.dashboard.index'))->assertOk()->assertSeeText(trans('marketplace::app.vendor.dashboard.actions.new-order', ['number' => $subOrder->increment_id]));

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.orders.index'))->assertOk()->assertSeeText($subOrder->increment_id);

    $this->get(route('admin.marketplace.orders.view', $subOrder->id))->assertOk();
});

it('hides another vendor\'s sub-order', function () {
    $subOrder = orderOne($this->createLiveListing());

    $this->actingAs($this->createVendorUser([], VendorStatus::ACTIVE), 'vendor')
        ->get(route('vendor.orders.show', $subOrder->id))
        ->assertNotFound();
});

it('lets an admin cancel an accepted sub-order and return the stock', function () {
    $listing = $this->createLiveListing();

    $subOrder = orderOne($listing);

    $this->actingAs($listing->vendor->owner, 'vendor')->post(route('vendor.orders.accept', $subOrder->id));

    $this->loginAsAdmin();

    $this->post(route('admin.marketplace.orders.cancel', $subOrder->id))->assertSessionHas('success');

    expect($subOrder->fresh())
        ->status->toBe(SubOrderStatus::CANCELLED)
        ->cancelled_by->toBe('admin')
        ->and($listing->fresh()->stock)->toBe(20000);
});
