<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Webkul\Marketplace\Services\MarketplaceSettings;
use Webkul\Marketplace\Services\SettlementService;

class RunSettlements extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:settlements:run {--cycle : Create the payout cycle now, whatever the configured schedule}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark delivered sub-orders past the return window as eligible, and create payouts on payout day';

    /**
     * Run the daily settlement job.
     */
    public function handle(SettlementService $settlementService, MarketplaceSettings $settings): int
    {
        $eligible = $settlementService->markEligible();

        $this->info("Marked {$eligible} sub-order(s) eligible for payout.");

        if (
            $this->option('cycle')
            || $settings->isPayoutDay(now())
        ) {
            $payouts = $settlementService->runCycle();

            $this->info('Created '.count($payouts).' payout(s).');
        }

        return self::SUCCESS;
    }
}
