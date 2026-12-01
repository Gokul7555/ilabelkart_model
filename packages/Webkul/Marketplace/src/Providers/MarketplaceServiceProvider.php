<?php

namespace Webkul\Marketplace\Providers;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Marketplace\Console\Commands\CheckCertificateExpiry;
use Webkul\Marketplace\Console\Commands\CheckIntegrity;
use Webkul\Marketplace\Console\Commands\CheckLowStock;
use Webkul\Marketplace\Console\Commands\ProcessOrderDeadlines;
use Webkul\Marketplace\Console\Commands\RunSettlements;
use Webkul\Marketplace\Console\Commands\SeedLabelCategories;
use Webkul\Marketplace\Http\Middleware\GuardOrderCancellation;
use Webkul\Marketplace\Listeners\EnforceMinimumOrderQuantity;
use Webkul\Marketplace\Listeners\OrderEvents;
use Webkul\Marketplace\Listeners\RefreshCertificateProducts;
use Webkul\Marketplace\Models\VendorUser;
use Webkul\Marketplace\Services\Sms\LogSmsGateway;
use Webkul\Marketplace\Services\Sms\SmsGateway;
use Webkul\Theme\ViewRenderEventManager;

class MarketplaceServiceProvider extends ServiceProvider
{
    /**
     * Register package services and configuration.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__).'/Config/marketplace.php', 'marketplace');

        $this->mergeConfigFrom(dirname(__DIR__).'/Config/menu.php', 'menu.admin');

        $this->mergeConfigFrom(dirname(__DIR__).'/Config/acl.php', 'acl');

        $this->mergeConfigFrom(dirname(__DIR__).'/Config/system.php', 'core');

        $this->mergeConfigFrom(dirname(__DIR__).'/Config/customer-menu.php', 'menu.customer');

        $this->registerAuth();

        $this->app->bindIf(SmsGateway::class, LogSmsGateway::class);
    }

    /**
     * Bootstrap package services.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(dirname(__DIR__).'/Database/Migrations');

        $this->loadRoutesFrom(dirname(__DIR__).'/Routes/web.php');

        $this->loadTranslationsFrom(dirname(__DIR__).'/Resources/lang', 'marketplace');

        $this->loadViewsFrom(dirname(__DIR__).'/Resources/views', 'marketplace');

        Blade::anonymousComponentPath(dirname(__DIR__).'/Resources/views/components', 'marketplace');

        if ($this->app->runningInConsole()) {
            $this->commands([
                CheckCertificateExpiry::class,
                CheckIntegrity::class,
                CheckLowStock::class,
                ProcessOrderDeadlines::class,
                RunSettlements::class,
                SeedLabelCategories::class,
            ]);
        }

        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('marketplace:certificates:check')->dailyAt('01:00')->withoutOverlapping();

            $schedule->command('marketplace:stock:check')->dailyAt('07:00')->withoutOverlapping();

            $schedule->command('marketplace:orders:deadlines')->hourly()->withoutOverlapping();

            $schedule->command('marketplace:settlements:run')->dailyAt('02:00')->withoutOverlapping();
        });

        $this->app->booted(function () {
            Route::getRoutes()->refreshNameLookups();

            Route::getRoutes()->getByName('shop.customers.account.orders.cancel')?->middleware(GuardOrderCancellation::class);
        });

        $this->registerListeners();
    }

    /**
     * Listen to cart and certificate events.
     */
    protected function registerListeners(): void
    {
        Event::listen('checkout.cart.add.before', [EnforceMinimumOrderQuantity::class, 'beforeAdd']);

        Event::listen('checkout.cart.update.before', [EnforceMinimumOrderQuantity::class, 'beforeUpdate']);

        Event::listen('marketplace.certificate.expired', RefreshCertificateProducts::class);

        Event::listen('marketplace.certificate.reviewed', RefreshCertificateProducts::class);

        Event::listen('checkout.order.save.after', [OrderEvents::class, 'placed']);

        Event::listen('sales.order.cancel.after', [OrderEvents::class, 'cancelled']);

        Event::listen('bagisto.shop.customers.account.orders.view.before', function (ViewRenderEventManager $eventManager) {
            $eventManager->addTemplate('marketplace::shop.order-sub-orders');
        });
    }

    /**
     * Register the vendor guard, user provider and password broker.
     */
    protected function registerAuth(): void
    {
        config([
            'auth.guards.vendor' => [
                'driver' => 'session',
                'provider' => 'vendor_users',
            ],
            'auth.providers.vendor_users' => [
                'driver' => 'eloquent',
                'model' => VendorUser::class,
            ],
            'auth.passwords.vendor_users' => [
                'provider' => 'vendor_users',
                'table' => 'marketplace_vendor_password_resets',
                'expire' => 60,
                'throttle' => 60,
            ],
        ]);
    }
}
