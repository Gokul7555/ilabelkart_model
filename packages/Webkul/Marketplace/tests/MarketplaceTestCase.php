<?php

namespace Webkul\Marketplace\Tests;

use Illuminate\Http\UploadedFile;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;
use Webkul\Admin\Tests\Concerns\AdminTestBench;
use Webkul\Customer\Models\Customer;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Repositories\VendorRepository;
use Webkul\Marketplace\Services\SubOrderManager;
use Webkul\Sales\Models\Order;
use Webkul\Shop\Tests\Concerns\ShopTestBench;
use Webkul\Theme\Facades\Themes;
use Webkul\Theme\Themes as ThemeRegistry;

class MarketplaceTestCase extends TestCase
{
    use AdminTestBench, ShopTestBench;

    /**
     * Send a request with a theme registry resolved for that request alone, as admin and storefront requests share a test.
     */
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null): TestResponse
    {
        Themes::clearResolvedInstance(ThemeRegistry::class);

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    /**
     * Create a vendor owner with a verified email and mobile, optionally in the given status.
     */
    public function createVendorUser(array $overrides = [], VendorStatus $status = VendorStatus::ONBOARDING): VendorUser
    {
        $user = app(VendorRepository::class)->createWithOwner(array_merge([
            'company_name' => 'Nova Labels '.uniqid(),
            'name' => 'Asha Rao',
            'email' => uniqid('vendor').'@example.com',
            'mobile' => '9876543210',
            'password' => 'Secret@123',
        ], $overrides));

        $user->forceFill([
            'email_verified_at' => now(),
            'mobile_verified_at' => now(),
        ])->save();

        $user->vendor->update(['status' => $status]);

        return $user->fresh();
    }

    /**
     * Fill every required onboarding step for the vendor of the given user.
     */
    public function completeOnboarding(VendorUser $user): void
    {
        $vendor = $user->vendor;

        $vendor->update([
            'legal_name' => 'Nova Labels Pvt Ltd',
            'business_type' => 'private_limited',
            'gstin' => '27AABCN1234F1Z5',
            'pan' => 'AABCN1234F',
            'phone' => '9876543210',
            'address_line1' => '12 MIDC Road',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
        ]);

        foreach (['pan', 'gst', 'cancelled_cheque'] as $type) {
            $vendor->documents()->create([
                'type' => $type,
                'path' => "marketplace/vendors/{$vendor->id}/kyc-documents/{$type}.pdf",
                'original_name' => "{$type}.pdf",
            ]);
        }

        $vendor->bankAccount()->create([
            'account_holder' => 'Nova Labels Pvt Ltd',
            'account_number' => '123456789012',
            'account_last4' => '9012',
            'ifsc' => 'HDFC0001234',
            'bank_name' => 'HDFC Bank',
        ]);

        $vendor->capability()->create([
            'print_methods' => ['woven'],
            'materials' => ['polyester'],
            'monthly_capacity' => 500000,
            'lead_time_days' => 7,
        ]);
    }

    /**
     * The form payload for a valid listing.
     */
    public function listingPayload(array $overrides = []): array
    {
        return array_merge([
            'action' => 'submit',
            'name' => 'Woven satin neck label',
            'sku' => 'WNL-40',
            'label_type' => 'woven_label',
            'material' => 'satin',
            'size' => '40 x 20 mm',
            'finish' => 'ultrasonic_cut',
            'moq' => 1000,
            'tiers' => [
                ['qty' => 1000, 'price' => '2.00'],
                ['qty' => 5000, 'price' => '1.60'],
            ],
            'stock' => 20000,
            'reorder_level' => 2000,
            'lead_time_days' => 7,
            'photos' => [UploadedFile::fake()->image('label.jpg', 300, 300)],
        ], $overrides);
    }

    /**
     * Create a pending listing for an active vendor, stored through the vendor form.
     */
    public function createPendingListing(?VendorUser $user = null, array $overrides = []): VendorProduct
    {
        $user ??= $this->createVendorUser([], VendorStatus::ACTIVE);

        $this->actingAs($user, 'vendor')->post(route('vendor.catalog.store'), $this->listingPayload($overrides));

        return VendorProduct::where('vendor_id', $user->vendor_id)->latest('id')->firstOrFail();
    }

    /**
     * Create a listing and approve it as an admin, publishing it to the storefront.
     */
    public function createLiveListing(?VendorUser $user = null, array $overrides = []): VendorProduct
    {
        $listing = $this->createPendingListing($user, $overrides);

        $this->loginAsAdmin();

        $this->post(route('admin.marketplace.products.decide', $listing->id), ['decision' => 'approve']);

        $listing = $listing->fresh();

        expect($listing->status)->toBe(ProductStatus::LIVE);

        return $listing;
    }

    /**
     * Sign in a new buyer and check out the given live listings with their quantities, cash on delivery.
     *
     * @param  array<int, array{0: VendorProduct, 1: int}>  $lines
     */
    public function placeMarketplaceOrder(array $lines): Order
    {
        $this->actingAs(Customer::factory()->create(), 'customer');

        $last = array_pop($lines);

        foreach ($lines as [$listing, $qty]) {
            $this->addProductToCart($listing->product_id, $qty)->assertOk();
        }

        $this->prepareCartForCheckout($last[0]->product_id, quantity: $last[1]);

        $response = $this->postJson(route('shop.checkout.onepage.orders.store'));

        return $this->assertOrderPlaced($response);
    }

    /**
     * Run a live listing through order, acceptance, dispatch and delivery, returning the delivered sub-order.
     */
    public function deliveredSubOrder(VendorProduct $listing, int $qty): SubOrder
    {
        $order = $this->placeMarketplaceOrder([[$listing, $qty]]);

        $subOrder = SubOrder::where('order_id', $order->id)->firstOrFail();

        $manager = app(SubOrderManager::class);

        $manager->accept($subOrder);

        $manager->dispatch($subOrder, ['courier' => 'Delhivery', 'awb_number' => 'AWB'.$subOrder->id, 'packages' => 1, 'invoice_number' => 'INV-'.$subOrder->id]);

        $manager->markDelivered($subOrder);

        return $subOrder->fresh();
    }
}
