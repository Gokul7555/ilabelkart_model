<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Repositories\SubOrderRepository;
use Webkul\Marketplace\Services\ComplaintService;
use Webkul\Marketplace\Services\RfqService;
use Webkul\Marketplace\Services\SubOrderManager;

class ProcessOrderDeadlines extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:orders:deadlines';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto-reject sub-orders not accepted in time, flag late dispatches, escalate unanswered complaints and expire quote requests';

    /**
     * Run the hourly order deadline checks.
     */
    public function handle(
        SubOrderRepository $subOrderRepository,
        SubOrderManager $subOrderManager,
        ComplaintService $complaintService,
        RfqService $rfqService,
    ): int {
        $rejected = 0;

        foreach ($subOrderRepository->pastAcceptDeadline() as $subOrder) {
            try {
                $subOrderManager->reject($subOrder, 'auto_timeout', null, 'system');

                $rejected++;
            } catch (ActionNotAllowed) {
                continue;
            }
        }

        $late = 0;

        foreach ($subOrderRepository->newlyLate() as $subOrder) {
            $subOrderManager->flagLate($subOrder);

            $late++;
        }

        $escalated = $complaintService->escalateOverdue();

        $expired = $rfqService->expireOverdue();

        $this->info("Auto-rejected {$rejected}, flagged {$late} late, escalated {$escalated} complaint(s), expired {$expired} quote request(s).");

        return self::SUCCESS;
    }
}
