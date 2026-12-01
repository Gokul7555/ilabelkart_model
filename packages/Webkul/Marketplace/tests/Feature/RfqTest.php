<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Webkul\Customer\Models\Customer;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\QuoteStatus;
use Webkul\Marketplace\Enums\RfqStatus;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\Rfq;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Notifications\CustomerUpdate;
use Webkul\Marketplace\Notifications\VendorUpdate;
use Webkul\Sales\Models\Order;

beforeEach(function () {
    Storage::fake('public');

    Storage::fake('local');

    Notification::fake();
});

/**
 * An active vendor whose capabilities cover woven polyester labels.
 */
function quotingVendor(array $capability = []): VendorUser
{
    $user = test()->createVendorUser([], VendorStatus::ACTIVE);

    test()->completeOnboarding($user);

    $user->vendor->capability->update(array_merge(['max_size_mm' => 100, 'max_colors' => 8], $capability));

    return $user->fresh();
}

/**
 * Sign in a new buyer and send a request for woven polyester labels.
 */
function requestQuote(array $overrides = []): Rfq
{
    test()->actingAs(Customer::factory()->create(), 'customer');

    test()->post(route('marketplace.rfqs.store'), array_merge([
        'label_type' => 'woven_label',
        'material' => 'polyester',
        'print_method' => 'woven',
        'finish' => '',
        'width_mm' => 40,
        'height_mm' => 20,
        'colors' => 4,
        'quantity' => 10000,
        'needed_by' => now()->addMonth()->toDateString(),
        'description' => 'Brand logo, black ground.',
        'artwork' => [UploadedFile::fake()->create('logo.pdf', 100, 'application/pdf')],
    ], $overrides))->assertRedirect();

    return Rfq::where('customer_id', auth()->guard('customer')->id())->latest('id')->firstOrFail();
}

/**
 * Send a quote as the vendor and return to the buyer's session.
 */
function sendQuote(Rfq $rfq, VendorUser $vendor, float $price, int $lead = 10): void
{
    $buyer = auth()->guard('customer')->user();

    test()->actingAs($vendor, 'vendor')
        ->post(route('vendor.rfqs.quote', $rfq->id), ['unit_price' => $price, 'lead_time_days' => $lead, 'valid_days' => 7, 'note' => ''])
        ->assertSessionHas('success');

    test()->actingAs($buyer, 'customer');
}

// ============================================================================
// Requesting
// ============================================================================

it('sends a request only to active vendors whose capabilities match', function () {
    $match = quotingVendor();

    $wrongMaterial = quotingVendor(['materials' => ['satin']]);

    $tooSmall = quotingVendor(['max_size_mm' => 30]);

    $fewColours = quotingVendor(['max_colors' => 2]);

    $inactive = quotingVendor();

    $inactive->vendor->update(['status' => VendorStatus::SUSPENDED]);

    $rfq = requestQuote();

    $invited = $rfq->invites()->pluck('vendor_id')->all();

    expect($invited)->toContain($match->vendor_id)
        ->not->toContain($wrongMaterial->vendor_id)
        ->not->toContain($tooSmall->vendor_id)
        ->not->toContain($fewColours->vendor_id)
        ->not->toContain($inactive->vendor_id)
        ->and($rfq->status)->toBe(RfqStatus::OPEN)
        ->and($rfq->finish)->toBeNull()
        ->and($rfq->artwork)->toHaveCount(1);

    Storage::disk('local')->assertExists($rfq->artwork[0]['path']);

    Notification::assertSentTo($match->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'rfq-invited');

    Notification::assertNotSentTo($wrongMaterial->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'rfq-invited');

    $this->get(route('marketplace.rfqs.index'))->assertOk()->assertSeeText($rfq->reference);

    $this->get(route('marketplace.rfqs.show', $rfq->id))->assertOk();

    $this->get(route('marketplace.rfqs.create'))->assertOk();

    $this->get(route('marketplace.rfqs.artwork', [$rfq->id, 0]))->assertOk();
});

it('validates the request form', function () {
    $this->actingAs(Customer::factory()->create(), 'customer')
        ->post(route('marketplace.rfqs.store'), ['quantity' => 5, 'needed_by' => now()->subDay()->toDateString()])
        ->assertSessionHasErrors(['label_type', 'material', 'width_mm', 'height_mm', 'quantity', 'needed_by']);
});

it('requires a signed-in buyer', function () {
    $this->get(route('marketplace.rfqs.create'))->assertRedirect();
});

// ============================================================================
// Quoting
// ============================================================================

it('lets invited vendors quote, update and pass, and emails the buyer', function () {
    $vendor = quotingVendor();

    $outsider = quotingVendor(['materials' => ['satin']]);

    $rfq = requestQuote();

    $this->actingAs($vendor, 'vendor');

    $this->get(route('vendor.rfqs.index'))->assertOk()->assertSeeText($rfq->reference);

    $this->get(route('vendor.rfqs.show', $rfq->id))->assertOk();

    $this->get(route('vendor.rfqs.artwork', [$rfq->id, 0]))->assertOk();

    $this->post(route('vendor.rfqs.quote', $rfq->id), ['unit_price' => 0])->assertSessionHasErrors(['unit_price', 'lead_time_days', 'valid_days']);

    $this->post(route('vendor.rfqs.quote', $rfq->id), ['unit_price' => 1.2, 'lead_time_days' => 10, 'valid_days' => 7])->assertSessionHas('success');

    $this->post(route('vendor.rfqs.quote', $rfq->id), ['unit_price' => 1.1, 'lead_time_days' => 9, 'valid_days' => 7])->assertSessionHas('success');

    expect($rfq->fresh()->status)->toBe(RfqStatus::QUOTED)
        ->and($rfq->quotes()->count())->toBe(1)
        ->and((float) $rfq->quotes()->first()->unit_price)->toBe(1.1);

    Notification::assertSentOnDemand(CustomerUpdate::class, fn ($notification) => $notification->event === 'quote-received');

    Notification::assertSentOnDemand(CustomerUpdate::class, fn ($notification) => $notification->event === 'quote-updated');

    $this->post(route('vendor.rfqs.pass', $rfq->id), ['reason' => 'Fully booked'])->assertSessionHas('success');

    expect($rfq->quotes()->first()->status)->toBe(QuoteStatus::WITHDRAWN);

    $this->actingAs($outsider, 'vendor')->get(route('vendor.rfqs.show', $rfq->id))->assertNotFound();
});

// ============================================================================
// Accepting And Ordering
// ============================================================================

it('turns an accepted quote into a buyer-only product in the cart and an auto-accepted order', function () {
    $winner = quotingVendor();

    $loser = quotingVendor();

    $rfq = requestQuote();

    $buyer = auth()->guard('customer')->user();

    sendQuote($rfq, $winner, 1.10, 9);

    sendQuote($rfq, $loser, 1.40, 7);

    $quote = $rfq->quotes()->where('vendor_id', $winner->vendor_id)->first();

    $this->post(route('marketplace.rfqs.accept', [$rfq->id, $quote->id]))->assertRedirect(route('shop.checkout.onepage.index'));

    $listing = VendorProduct::firstWhere('rfq_quote_id', $quote->id);

    expect($rfq->fresh()->status)->toBe(RfqStatus::ACCEPTED)
        ->and($quote->fresh()->status)->toBe(QuoteStatus::ACCEPTED)
        ->and($rfq->quotes()->where('vendor_id', $loser->vendor_id)->first()->status)->toBe(QuoteStatus::DECLINED)
        ->and($listing->isFromQuote())->toBeTrue()
        ->and((bool) $listing->product->visible_individually)->toBeFalse()
        ->and((float) $listing->product->price)->toBe(1.1)
        ->and($this->getJson(route('shop.api.checkout.cart.index'))->json('data.items.0.quantity'))->toBe(10000);

    Notification::assertSentTo($loser->vendor->owner, VendorUpdate::class, fn ($notification) => $notification->event === 'quote-declined');

    $this->actingAs($winner, 'vendor')->get(route('vendor.catalog.index'))->assertOk()->assertDontSeeText($rfq->reference);

    $this->actingAs(Customer::factory()->create(), 'customer')
        ->postJson(route('shop.api.checkout.cart.store'), ['product_id' => $listing->product_id, 'quantity' => 10000])
        ->assertStatus(400)
        ->assertJsonFragment(['message' => trans('marketplace::app.rfq.errors.not-your-quote')]);

    $this->actingAs($buyer, 'customer');

    $this->post(route('marketplace.rfqs.checkout', $rfq->id))->assertRedirect(route('shop.checkout.onepage.index'));

    $address = $this->storefrontAddress();

    $this->postJson(route('shop.checkout.onepage.addresses.store'), ['billing' => array_merge($address, ['use_for_shipping' => true]), 'shipping' => $address]);

    $this->postJson(route('shop.checkout.onepage.shipping_methods.store'), ['shipping_method' => 'free_free']);

    $this->postJson(route('shop.checkout.onepage.payment_methods.store'), ['payment' => ['method' => 'cashondelivery']]);

    $this->postJson(route('shop.checkout.onepage.orders.store'))
        ->assertOk()
        ->assertJsonPath('data.redirect_url', route('shop.checkout.onepage.success'));

    $order = Order::findOrFail(session('order_id'));

    expect($order->status)->toBe(Order::STATUS_PROCESSING);

    $subOrder = SubOrder::firstWhere('order_id', $order->id);

    expect($subOrder->vendor_id)->toBe($winner->vendor_id)
        ->and($subOrder->status)->toBe(SubOrderStatus::ACCEPTED)
        ->and($subOrder->promised_by->isSameDay(now()->addDays(9)))->toBeTrue()
        ->and((float) $subOrder->base_sub_total)->toBe(11000.0)
        ->and($rfq->fresh()->status)->toBe(RfqStatus::ORDERED)
        ->and($rfq->fresh()->order_id)->toBe($order->id)
        ->and($listing->fresh()->status)->toBe(ProductStatus::PAUSED);

    $this->get(route('marketplace.rfqs.show', $rfq->id))->assertOk()->assertSeeText(trans('marketplace::app.rfq.ordered-hint'));

    $this->artisan('marketplace:integrity')->assertSuccessful();
});

it('refuses an expired quote or request and lets the buyer close one', function () {
    $vendor = quotingVendor();

    $rfq = requestQuote();

    sendQuote($rfq, $vendor, 1.2);

    $this->travel(8)->days();

    $this->post(route('marketplace.rfqs.accept', [$rfq->id, $rfq->quotes()->first()->id]))->assertSessionHas('error');

    $this->artisan('marketplace:orders:deadlines')->assertSuccessful();

    expect($rfq->fresh()->status)->toBe(RfqStatus::EXPIRED);

    $second = requestQuote();

    $this->post(route('marketplace.rfqs.close', $second->id))->assertSessionHas('success');

    expect($second->fresh()->status)->toBe(RfqStatus::CLOSED);
});

it('hides another buyer\'s request', function () {
    $rfq = requestQuote();

    $this->actingAs(Customer::factory()->create(), 'customer')
        ->get(route('marketplace.rfqs.show', $rfq->id))
        ->assertNotFound();
});

// ============================================================================
// Admin
// ============================================================================

it('shows requests, invites and quotes to the team', function () {
    $vendor = quotingVendor();

    $rfq = requestQuote();

    sendQuote($rfq, $vendor, 1.25);

    $this->loginAsAdmin();

    $this->get(route('admin.marketplace.rfqs.index'))->assertOk()->assertSeeText($rfq->reference);

    $this->get(route('admin.marketplace.rfqs.view', $rfq->id))->assertOk()->assertSeeText($vendor->vendor->company_name);

    $this->get(route('admin.marketplace.rfqs.artwork', [$rfq->id, 0]))->assertOk();
});
