<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Webkul\Marketplace\Repositories\VendorProductRepository;
use Webkul\Marketplace\Services\Notifier;

class CheckLowStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:stock:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Alert vendors once about live products at or below their reorder level';

    /**
     * Run the daily low stock check.
     */
    public function handle(VendorProductRepository $vendorProductRepository, Notifier $notifier): int
    {
        foreach ($vendorProductRepository->dueForLowStockAlert() as $listing) {
            $notifier->vendor($listing->vendor, 'low-stock', [
                'product' => $listing->name,
                'stock' => number_format($listing->stock),
            ]);

            $listing->update(['low_stock_notified_at' => now()]);
        }

        $this->info('Low stock check complete.');

        return self::SUCCESS;
    }
}
