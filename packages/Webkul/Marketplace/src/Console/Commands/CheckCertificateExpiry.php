<?php

namespace Webkul\Marketplace\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Event;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Repositories\VendorCertificateRepository;
use Webkul\Marketplace\Services\Notifier;

class CheckCertificateExpiry extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'marketplace:certificates:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warn vendors about certificates nearing expiry and expire the ones past their date';

    /**
     * Run the daily certificate expiry check.
     */
    public function handle(VendorCertificateRepository $certificateRepository, Notifier $notifier): int
    {
        $warningDays = config('marketplace.certificate_expiry_warning_days');

        foreach ($certificateRepository->dueForExpiryWarning($warningDays) as $certificate) {
            $replace = [
                'type' => trans('marketplace::app.certificate-types.'.$certificate->type->value),
                'date' => $certificate->expires_on->toFormattedDateString(),
            ];

            $notifier->vendor($certificate->vendor, 'certificate-expiring', $replace);

            $notifier->admin($certificate->vendor, 'certificate-expiring', $replace);

            $certificate->update(['expiry_notified_at' => now()]);
        }

        foreach ($certificateRepository->overdue() as $certificate) {
            $certificate->update(['status' => ReviewStatus::EXPIRED]);

            Event::dispatch('marketplace.certificate.expired', $certificate);

            $notifier->vendor($certificate->vendor, 'certificate-expired', [
                'type' => trans('marketplace::app.certificate-types.'.$certificate->type->value),
            ]);
        }

        $this->info('Certificate expiry check complete.');

        return self::SUCCESS;
    }
}
