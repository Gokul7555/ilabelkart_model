<?php

use Illuminate\Support\Facades\Route;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;
use Webkul\Marketplace\Http\Controllers\Admin\CommissionController;
use Webkul\Marketplace\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use Webkul\Marketplace\Http\Controllers\Admin\OrderController as AdminOrderController;
use Webkul\Marketplace\Http\Controllers\Admin\PayoutController;
use Webkul\Marketplace\Http\Controllers\Admin\ProductController as AdminProductController;
use Webkul\Marketplace\Http\Controllers\Admin\RfqController as AdminRfqController;
use Webkul\Marketplace\Http\Controllers\Admin\VendorController as AdminVendorController;
use Webkul\Marketplace\Http\Controllers\Auth\PasswordController;
use Webkul\Marketplace\Http\Controllers\Auth\RegistrationController;
use Webkul\Marketplace\Http\Controllers\Auth\SessionController;
use Webkul\Marketplace\Http\Controllers\Auth\VerificationController;
use Webkul\Marketplace\Http\Controllers\Shop\ComplaintController as ShopComplaintController;
use Webkul\Marketplace\Http\Controllers\Shop\RfqController as ShopRfqController;
use Webkul\Marketplace\Http\Controllers\Shop\SubOrderController as ShopSubOrderController;
use Webkul\Marketplace\Http\Controllers\Vendor\CapabilityController;
use Webkul\Marketplace\Http\Controllers\Vendor\CatalogController;
use Webkul\Marketplace\Http\Controllers\Vendor\CompanyController;
use Webkul\Marketplace\Http\Controllers\Vendor\ComplaintController;
use Webkul\Marketplace\Http\Controllers\Vendor\DashboardController;
use Webkul\Marketplace\Http\Controllers\Vendor\KycController;
use Webkul\Marketplace\Http\Controllers\Vendor\OnboardingController;
use Webkul\Marketplace\Http\Controllers\Vendor\OrderController;
use Webkul\Marketplace\Http\Controllers\Vendor\RfqController;
use Webkul\Marketplace\Http\Controllers\Vendor\SettlementController;
use Webkul\Marketplace\Http\Middleware\AuthenticateVendor;

Route::middleware(['web', 'shop', NoCacheMiddleware::class])->group(function () {
    Route::controller(SessionController::class)->group(function () {
        Route::get('login', 'create')->name('marketplace.login');

        Route::post('login', 'store')->middleware('throttle:20,1')->name('marketplace.login.store');
    });

    Route::controller(RegistrationController::class)->prefix('vendor/register')->group(function () {
        Route::get('', 'create')->name('marketplace.register');

        Route::post('', 'store')->middleware('throttle:10,1')->name('marketplace.register.store');
    });

    Route::controller(PasswordController::class)->prefix('vendor/password')->group(function () {
        Route::get('forgot', 'request')->name('marketplace.password.request');

        Route::post('forgot', 'email')->middleware('throttle:6,1')->name('marketplace.password.email');

        Route::get('reset/{token}', 'edit')->name('marketplace.password.reset');

        Route::post('reset', 'update')->name('marketplace.password.update');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class])->prefix('vendor')->group(function () {
    Route::post('logout', [SessionController::class, 'destroy'])->name('vendor.session.destroy');

    Route::controller(VerificationController::class)->prefix('verify')->group(function () {
        Route::get('', 'show')->name('vendor.verify.show');

        Route::post('{channel}/send', 'send')->whereIn('channel', ['email', 'mobile'])->name('vendor.verify.send');

        Route::post('{channel}', 'verify')->whereIn('channel', ['email', 'mobile'])->middleware('throttle:10,1')->name('vendor.verify.store');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':verified'])->prefix('vendor')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('vendor.dashboard.index');

    Route::controller(OnboardingController::class)->prefix('onboarding')->group(function () {
        Route::get('', 'index')->name('vendor.onboarding.index');

        Route::post('submit', 'submit')->name('vendor.onboarding.submit');
    });

    Route::controller(CompanyController::class)->prefix('company')->group(function () {
        Route::get('', 'edit')->name('vendor.company.edit');

        Route::put('', 'update')->name('vendor.company.update');
    });

    Route::controller(KycController::class)->prefix('kyc')->group(function () {
        Route::get('', 'index')->name('vendor.kyc.index');

        Route::post('documents/{type}', 'storeDocument')->name('vendor.kyc.documents.store');

        Route::put('bank', 'updateBank')->name('vendor.kyc.bank.update');

        Route::post('certificates', 'storeCertificate')->name('vendor.kyc.certificates.store');

        Route::get('files/{kind}/{id}', 'download')->whereIn('kind', ['document', 'certificate'])->name('vendor.kyc.files.download');
    });

    Route::controller(CapabilityController::class)->prefix('capabilities')->group(function () {
        Route::get('', 'edit')->name('vendor.capabilities.edit');

        Route::put('', 'update')->name('vendor.capabilities.update');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace/vendors')->group(function () {
    Route::controller(AdminVendorController::class)->group(function () {
        Route::get('', 'index')->name('admin.marketplace.vendors.index');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.vendors.view');

        Route::post('{id}/decide', 'decide')->whereNumber('id')->name('admin.marketplace.vendors.decide');

        Route::post('{id}/documents/{documentId}/review', 'reviewDocument')->whereNumber(['id', 'documentId'])->name('admin.marketplace.vendors.documents.review');

        Route::post('{id}/bank/review', 'reviewBank')->whereNumber('id')->name('admin.marketplace.vendors.bank.review');

        Route::post('{id}/certificates/{certificateId}/review', 'reviewCertificate')->whereNumber(['id', 'certificateId'])->name('admin.marketplace.vendors.certificates.review');

        Route::get('{id}/files/{kind}/{fileId}', 'download')->whereNumber(['id', 'fileId'])->whereIn('kind', ['document', 'certificate'])->name('admin.marketplace.vendors.files.download');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':selling'])->prefix('vendor/catalog')->group(function () {
    Route::controller(CatalogController::class)->group(function () {
        Route::get('', 'index')->name('vendor.catalog.index');

        Route::get('create', 'create')->name('vendor.catalog.create');

        Route::post('', 'store')->name('vendor.catalog.store');

        Route::get('{id}', 'show')->whereNumber('id')->name('vendor.catalog.show');

        Route::get('{id}/edit', 'edit')->whereNumber('id')->name('vendor.catalog.edit');

        Route::put('{id}', 'update')->whereNumber('id')->name('vendor.catalog.update');

        Route::post('{id}/pause', 'pause')->whereNumber('id')->name('vendor.catalog.pause');

        Route::post('{id}/resume', 'resume')->whereNumber('id')->name('vendor.catalog.resume');

        Route::post('{id}/restock', 'restock')->whereNumber('id')->name('vendor.catalog.restock');

        Route::delete('{id}', 'destroy')->whereNumber('id')->name('vendor.catalog.destroy');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace/products')->group(function () {
    Route::controller(AdminProductController::class)->group(function () {
        Route::get('', 'index')->name('admin.marketplace.products.index');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.products.view');

        Route::post('{id}/decide', 'decide')->whereNumber('id')->name('admin.marketplace.products.decide');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':selling'])->prefix('vendor/orders')->group(function () {
    Route::controller(OrderController::class)->group(function () {
        Route::get('', 'index')->name('vendor.orders.index');

        Route::get('{id}', 'show')->whereNumber('id')->name('vendor.orders.show');

        Route::post('{id}/accept', 'accept')->whereNumber('id')->name('vendor.orders.accept');

        Route::post('{id}/reject', 'reject')->whereNumber('id')->name('vendor.orders.reject');

        Route::post('{id}/production', 'startProduction')->whereNumber('id')->name('vendor.orders.production');

        Route::post('{id}/dispatch', 'dispatchOrder')->whereNumber('id')->name('vendor.orders.dispatch');

        Route::post('{id}/cancellation/approve', 'approveCancellation')->whereNumber('id')->name('vendor.orders.cancellation.approve');

        Route::post('{id}/cancellation/decline', 'declineCancellation')->whereNumber('id')->name('vendor.orders.cancellation.decline');

        Route::get('{id}/invoice', 'invoice')->whereNumber('id')->name('vendor.orders.invoice');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace/orders')->group(function () {
    Route::controller(AdminOrderController::class)->group(function () {
        Route::get('', 'index')->name('admin.marketplace.orders.index');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.orders.view');

        Route::post('{id}/cancel', 'cancel')->whereNumber('id')->name('admin.marketplace.orders.cancel');

        Route::post('{id}/cancellation/decline', 'declineCancellation')->whereNumber('id')->name('admin.marketplace.orders.cancellation.decline');

        Route::post('{id}/delivered', 'markDelivered')->whereNumber('id')->name('admin.marketplace.orders.delivered');

        Route::post('{id}/refund', 'refund')->whereNumber('id')->name('admin.marketplace.orders.refund');

        Route::get('{id}/invoice', 'invoice')->whereNumber('id')->name('admin.marketplace.orders.invoice');
    });
});

Route::middleware(['web', 'shop', 'customer', NoCacheMiddleware::class])->prefix('customer/account/sub-orders')->group(function () {
    Route::controller(ShopSubOrderController::class)->group(function () {
        Route::post('{id}/cancel', 'cancel')->whereNumber('id')->name('marketplace.shop.sub_orders.cancel');

        Route::post('{id}/cancellation', 'requestCancellation')->whereNumber('id')->name('marketplace.shop.sub_orders.cancellation');

        Route::post('{id}/delivered', 'confirmDelivery')->whereNumber('id')->name('marketplace.shop.sub_orders.delivered');

        Route::get('{id}/invoice', 'invoice')->whereNumber('id')->name('marketplace.shop.sub_orders.invoice');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':selling'])->prefix('vendor/settlements')->group(function () {
    Route::controller(SettlementController::class)->group(function () {
        Route::get('', 'index')->name('vendor.settlements.index');

        Route::get('{id}', 'show')->whereNumber('id')->name('vendor.settlements.show');

        Route::get('{id}/statement', 'statement')->whereNumber('id')->name('vendor.settlements.statement');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace')->group(function () {
    Route::controller(PayoutController::class)->prefix('payouts')->group(function () {
        Route::get('', 'index')->name('admin.marketplace.payouts.index');

        Route::post('run-cycle', 'runCycle')->name('admin.marketplace.payouts.run_cycle');

        Route::post('adjustments', 'storeAdjustment')->name('admin.marketplace.payouts.adjustments.store');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.payouts.view');

        Route::post('{id}/release', 'release')->whereNumber('id')->name('admin.marketplace.payouts.release');

        Route::post('{id}/paid', 'markPaid')->whereNumber('id')->name('admin.marketplace.payouts.paid');

        Route::post('{id}/hold', 'hold')->whereNumber('id')->name('admin.marketplace.payouts.hold');

        Route::post('{id}/resume', 'resume')->whereNumber('id')->name('admin.marketplace.payouts.resume');
    });

    Route::controller(CommissionController::class)->prefix('commission')->group(function () {
        Route::get('', 'index')->name('admin.marketplace.commission.index');

        Route::post('rules', 'store')->name('admin.marketplace.commission.rules.store');

        Route::delete('rules/{id}', 'destroy')->whereNumber('id')->name('admin.marketplace.commission.rules.destroy');

        Route::put('vendors/{id}', 'updateVendor')->whereNumber('id')->name('admin.marketplace.commission.vendors.update');
    });
});

Route::middleware(['web', 'shop', 'customer', NoCacheMiddleware::class])->prefix('customer/account')->group(function () {
    Route::controller(ShopComplaintController::class)->group(function () {
        Route::post('sub-orders/{id}/complaints', 'store')->whereNumber('id')->middleware('throttle:10,1')->name('marketplace.shop.complaints.store');

        Route::get('complaints/{id}/photos/{index}', 'photo')->whereNumber(['id', 'index'])->name('marketplace.shop.complaints.photo');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':selling'])->prefix('vendor/complaints')->group(function () {
    Route::controller(ComplaintController::class)->group(function () {
        Route::get('', 'index')->name('vendor.complaints.index');

        Route::get('{id}', 'show')->whereNumber('id')->name('vendor.complaints.show');

        Route::post('{id}/accept', 'accept')->whereNumber('id')->name('vendor.complaints.accept');

        Route::post('{id}/dispute', 'dispute')->whereNumber('id')->name('vendor.complaints.dispute');

        Route::post('{id}/reprint', 'reprint')->whereNumber('id')->name('vendor.complaints.reprint');

        Route::get('{id}/photos/{index}', 'photo')->whereNumber(['id', 'index'])->name('vendor.complaints.photo');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace/complaints')->group(function () {
    Route::controller(AdminComplaintController::class)->group(function () {
        Route::get('', 'index')->name('admin.marketplace.complaints.index');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.complaints.view');

        Route::post('{id}/decide', 'decide')->whereNumber('id')->name('admin.marketplace.complaints.decide');

        Route::post('{id}/refunded', 'markRefunded')->whereNumber('id')->name('admin.marketplace.complaints.refunded');

        Route::get('{id}/photos/{index}', 'photo')->whereNumber(['id', 'index'])->name('admin.marketplace.complaints.photo');
    });
});

Route::middleware(['web', 'shop', 'customer', NoCacheMiddleware::class])->prefix('quotes')->group(function () {
    Route::controller(ShopRfqController::class)->group(function () {
        Route::get('', 'index')->name('marketplace.rfqs.index');

        Route::get('create', 'create')->name('marketplace.rfqs.create');

        Route::post('', 'store')->middleware('throttle:10,1')->name('marketplace.rfqs.store');

        Route::get('{id}', 'show')->whereNumber('id')->name('marketplace.rfqs.show');

        Route::post('{id}/quotes/{quoteId}/accept', 'accept')->whereNumber(['id', 'quoteId'])->name('marketplace.rfqs.accept');

        Route::post('{id}/checkout', 'checkout')->whereNumber('id')->name('marketplace.rfqs.checkout');

        Route::post('{id}/close', 'close')->whereNumber('id')->name('marketplace.rfqs.close');

        Route::get('{id}/artwork/{index}', 'artwork')->whereNumber(['id', 'index'])->name('marketplace.rfqs.artwork');
    });
});

Route::middleware(['web', NoCacheMiddleware::class, AuthenticateVendor::class.':selling'])->prefix('vendor/quote-requests')->group(function () {
    Route::controller(RfqController::class)->group(function () {
        Route::get('', 'index')->name('vendor.rfqs.index');

        Route::get('{id}', 'show')->whereNumber('id')->name('vendor.rfqs.show');

        Route::post('{id}/quote', 'quote')->whereNumber('id')->name('vendor.rfqs.quote');

        Route::post('{id}/pass', 'pass')->whereNumber('id')->name('vendor.rfqs.pass');

        Route::get('{id}/artwork/{index}', 'artwork')->whereNumber(['id', 'index'])->name('vendor.rfqs.artwork');
    });
});

Route::middleware(['web', 'admin', NoCacheMiddleware::class])->prefix(config('app.admin_url').'/marketplace/quote-requests')->group(function () {
    Route::controller(AdminRfqController::class)->group(function () {
        Route::get('', 'index')->name('admin.marketplace.rfqs.index');

        Route::get('{id}', 'view')->whereNumber('id')->name('admin.marketplace.rfqs.view');

        Route::get('{id}/artwork/{index}', 'artwork')->whereNumber(['id', 'index'])->name('admin.marketplace.rfqs.artwork');
    });
});
