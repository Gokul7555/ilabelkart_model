<?php

namespace Webkul\Marketplace\Services;

use Webkul\Marketplace\Enums\DocumentType;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Enums\StepStatus;
use Webkul\Marketplace\Models\Vendor;

class OnboardingService
{
    /**
     * The company fields that must be filled for the company step to be done.
     */
    public const REQUIRED_COMPANY_FIELDS = [
        'company_name',
        'legal_name',
        'business_type',
        'gstin',
        'pan',
        'phone',
        'address_line1',
        'city',
        'state',
        'pincode',
    ];

    /**
     * Build the onboarding checklist for the vendor, in display order.
     *
     * @return array<int, array{key: string, status: StepStatus, required: bool, route: string|null}>
     */
    public function steps(Vendor $vendor): array
    {
        $vendor->loadMissing(['documents', 'bankAccount', 'certificates', 'capability']);

        return [
            $this->step('company', $this->companyStatus($vendor), true, 'vendor.company.edit'),
            $this->step('kyc', $this->kycStatus($vendor), true, 'vendor.kyc.index'),
            $this->step('bank', $this->bankStatus($vendor), true, 'vendor.kyc.index'),
            $this->step('capabilities', $this->capabilityStatus($vendor), true, 'vendor.capabilities.edit'),
            $this->step('certificates', $vendor->certificates->isEmpty() ? StepStatus::NOT_STARTED : StepStatus::DONE, false, 'vendor.kyc.index'),
            $this->step('first-product', StepStatus::LOCKED, false, null),
        ];
    }

    /**
     * The share of required steps that are done, as a whole percentage.
     */
    public function progress(Vendor $vendor): int
    {
        $required = array_filter($this->steps($vendor), fn ($step) => $step['required']);

        $done = array_filter($required, fn ($step) => $step['status'] === StepStatus::DONE);

        return (int) round(count($done) / count($required) * 100);
    }

    /**
     * Whether every required step is done and the status allows submission.
     */
    public function canSubmit(Vendor $vendor): bool
    {
        return $vendor->status->canSubmit()
            && $this->progress($vendor) === 100;
    }

    /**
     * Whether everything an admin must verify before approval is verified.
     */
    public function isReadyForApproval(Vendor $vendor): bool
    {
        $vendor->loadMissing(['documents', 'bankAccount']);

        foreach (DocumentType::required() as $type) {
            $document = $vendor->documents->firstWhere('type', $type);

            if ($document?->status !== ReviewStatus::VERIFIED) {
                return false;
            }
        }

        return $vendor->bankAccount?->status === ReviewStatus::VERIFIED;
    }

    /**
     * Build a single checklist entry.
     */
    protected function step(string $key, StepStatus $status, bool $required, ?string $route): array
    {
        return compact('key', 'status', 'required', 'route');
    }

    /**
     * The company details step status.
     */
    protected function companyStatus(Vendor $vendor): StepStatus
    {
        $filled = array_filter(self::REQUIRED_COMPANY_FIELDS, fn ($field) => filled($vendor->{$field}));

        return match (count($filled)) {
            count(self::REQUIRED_COMPANY_FIELDS) => StepStatus::DONE,
            0 => StepStatus::NOT_STARTED,
            default => StepStatus::IN_PROGRESS,
        };
    }

    /**
     * The KYC step status: done once every required document is uploaded and none is rejected.
     */
    protected function kycStatus(Vendor $vendor): StepStatus
    {
        if ($vendor->documents->isEmpty()) {
            return StepStatus::NOT_STARTED;
        }

        foreach (DocumentType::required() as $type) {
            $document = $vendor->documents->firstWhere('type', $type);

            if (
                ! $document
                || $document->status === ReviewStatus::REJECTED
            ) {
                return StepStatus::IN_PROGRESS;
            }
        }

        return StepStatus::DONE;
    }

    /**
     * The bank details step status.
     */
    protected function bankStatus(Vendor $vendor): StepStatus
    {
        return match (true) {
            ! $vendor->bankAccount => StepStatus::NOT_STARTED,
            $vendor->bankAccount->status === ReviewStatus::REJECTED => StepStatus::IN_PROGRESS,
            default => StepStatus::DONE,
        };
    }

    /**
     * The capabilities step status.
     */
    protected function capabilityStatus(Vendor $vendor): StepStatus
    {
        return match (true) {
            ! $vendor->capability => StepStatus::NOT_STARTED,
            $vendor->capability->isComplete() => StepStatus::DONE,
            default => StepStatus::IN_PROGRESS,
        };
    }
}
