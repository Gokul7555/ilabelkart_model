<?php

namespace Webkul\Marketplace\Enums;

enum VendorStatus: string
{
    case ONBOARDING = 'onboarding';
    case UNDER_REVIEW = 'under_review';
    case CHANGES_REQUESTED = 'changes_requested';
    case REJECTED = 'rejected';
    case ACTIVE = 'active';
    case WARNING = 'warning';
    case SUSPENDED = 'suspended';
    case BLOCKED = 'blocked';

    /**
     * The statuses from which the vendor may submit the application for review.
     */
    public function canSubmit(): bool
    {
        return in_array($this, [self::ONBOARDING, self::CHANGES_REQUESTED, self::REJECTED], true);
    }

    /**
     * Whether a vendor in this status may sell on the marketplace.
     */
    public function canSell(): bool
    {
        return in_array($this, [self::ACTIVE, self::WARNING], true);
    }

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::ACTIVE => 'green',
            self::UNDER_REVIEW => 'blue',
            self::CHANGES_REQUESTED, self::WARNING => 'amber',
            self::REJECTED, self::SUSPENDED, self::BLOCKED => 'red',
            default => 'grey',
        };
    }
}
