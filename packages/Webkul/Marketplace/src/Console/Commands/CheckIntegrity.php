<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Marketplace\Repositories\VendorProductRepository;
use Webkul\Marketplace\Services\StockLedger;

class CheckIntegrity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:integrity {--fix : Re-sync storefront stock and reservations from the marketplace records}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check marketplace data for drift: stock, reservations, sub-order totals, settlements and payouts';

    /**
     * The problems found, as check name and detail.
     *
     * @var array<int, array{0: string, 1: string}>
     */
    protected array $problems = [];

    /**
     * Run every check and report the problems; exits non-zero when any remain.
     */
    public function handle(VendorProductRepository $vendorProductRepository, StockLedger $stockLedger): int
    {
        $this->problems = [];

        $this->checkStock($vendorProductRepository, $stockLedger);

        $this->checkSubOrderTotals();

        $this->checkSettlements();

        $this->checkPayoutTotals();

        if (! $this->problems) {
            $this->info('No problems found.');

            return self::SUCCESS;
        }

        $this->table(['Check', 'Problem'], $this->problems);

        return self::FAILURE;
    }

    /**
     * Compare each published listing's storefront stock and reservation with the marketplace records.
     */
    protected function checkStock(VendorProductRepository $vendorProductRepository, StockLedger $stockLedger): void
    {
        $channelId = core()->getDefaultChannel()->id;

        foreach ($vendorProductRepository->findWhereNotNull('published_at')->filter(fn ($listing) => ! $listing->product_id) as $listing) {
            $this->problems[] = ['stock', "Listing {$listing->id} was published but its storefront product was deleted."];
        }

        foreach ($vendorProductRepository->scopeQuery(fn ($query) => $query->whereNotNull('product_id'))->with('product')->all() as $listing) {
            if (! $listing->product) {
                $this->problems[] = ['stock', "Listing {$listing->id} points to a deleted storefront product."];

                continue;
            }

            $storefront = (int) $listing->product->inventories()->sum('qty');

            $reserved = (int) $listing->product->ordered_inventories()->where('channel_id', $channelId)->sum('qty');

            $awaiting = (int) DB::table('marketplace_sub_order_items')
                ->join('marketplace_sub_orders', 'marketplace_sub_orders.id', '=', 'marketplace_sub_order_items.sub_order_id')
                ->where('marketplace_sub_order_items.vendor_product_id', $listing->id)
                ->where('marketplace_sub_orders.status', SubOrderStatus::AWAITING->value)
                ->sum('marketplace_sub_order_items.qty');

            if (
                $storefront === $listing->stock
                && $reserved === $awaiting
            ) {
                continue;
            }

            if ($this->option('fix')) {
                $stockLedger->reconcile($listing);

                $this->line("Fixed stock of listing {$listing->id}.");

                continue;
            }

            $this->problems[] = ['stock', "Listing {$listing->id}: storefront {$storefront} vs stock {$listing->stock}, reserved {$reserved} vs awaiting {$awaiting}."];
        }
    }

    /**
     * Check each sub-order's subtotal equals the sum of its lines.
     */
    protected function checkSubOrderTotals(): void
    {
        $rows = DB::table('marketplace_sub_orders')
            ->leftJoin('marketplace_sub_order_items', 'marketplace_sub_order_items.sub_order_id', '=', 'marketplace_sub_orders.id')
            ->groupBy('marketplace_sub_orders.id', 'marketplace_sub_orders.increment_id', 'marketplace_sub_orders.base_sub_total')
            ->select('marketplace_sub_orders.increment_id', 'marketplace_sub_orders.base_sub_total', DB::raw('coalesce(sum(marketplace_sub_order_items.base_total), 0) as items_total'))
            ->get();

        foreach ($rows as $row) {
            if (abs((float) $row->base_sub_total - (float) $row->items_total) > 0.01) {
                $this->problems[] = ['sub-order', "{$row->increment_id}: subtotal {$row->base_sub_total} vs items {$row->items_total}."];
            }
        }
    }

    /**
     * Check settlement lines only exist for delivered sub-orders and add up.
     */
    protected function checkSettlements(): void
    {
        $lines = DB::table('marketplace_settlement_lines')
            ->leftJoin('marketplace_sub_orders', 'marketplace_sub_orders.id', '=', 'marketplace_settlement_lines.sub_order_id')
            ->whereNotNull('marketplace_settlement_lines.sub_order_id')
            ->select('marketplace_settlement_lines.*', 'marketplace_sub_orders.status as sub_order_status')
            ->get();

        foreach ($lines as $line) {
            if ($line->sub_order_status !== SubOrderStatus::DELIVERED->value) {
                $this->problems[] = ['settlement', "Line {$line->id} settles a sub-order that is {$line->sub_order_status}."];
            }

            $expected = round((float) $line->gross_amount - (float) $line->commission_amount - (float) $line->tds_amount, 2);

            if (abs($expected - (float) $line->net_amount) > 0.01) {
                $this->problems[] = ['settlement', "Line {$line->id}: net {$line->net_amount} vs {$expected}."];
            }
        }
    }

    /**
     * Check each payout's totals equal the sum of its lines.
     */
    protected function checkPayoutTotals(): void
    {
        $rows = DB::table('marketplace_payouts')
            ->leftJoin('marketplace_settlement_lines', 'marketplace_settlement_lines.payout_id', '=', 'marketplace_payouts.id')
            ->groupBy('marketplace_payouts.id', 'marketplace_payouts.reference', 'marketplace_payouts.net_amount', 'marketplace_payouts.line_count')
            ->select(
                'marketplace_payouts.reference',
                'marketplace_payouts.net_amount',
                'marketplace_payouts.line_count',
                DB::raw('coalesce(sum(marketplace_settlement_lines.net_amount), 0) as lines_net'),
                DB::raw('count(marketplace_settlement_lines.id) as lines_count')
            )
            ->get();

        foreach ($rows as $row) {
            if (
                abs((float) $row->net_amount - (float) $row->lines_net) > 0.01
                || (int) $row->line_count !== (int) $row->lines_count
            ) {
                $this->problems[] = ['payout', "{$row->reference}: net {$row->net_amount} vs lines {$row->lines_net}, {$row->line_count} vs {$row->lines_count} lines."];
            }
        }
    }
}
