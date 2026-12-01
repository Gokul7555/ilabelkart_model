<?php

namespace Webkul\Marketplace\Enums;

enum SubOrderStatus: string
{
    case AWAITING = 'awaiting';
    case ACCEPTED = 'accepted';
    case IN_PRODUCTION = 'in_production';
    case DISPATCHED = 'dispatched';
    case DELIVERED = 'delivered';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    /**
     * The statuses the vendor has committed to and must still dispatch.
     *
     * @return self[]
     */
    public static function inFulfilment(): array
    {
        return [self::ACCEPTED, self::IN_PRODUCTION];
    }

    /**
     * Whether the sub-order ended without being fulfilled.
     */
    public function isClosed(): bool
    {
        return in_array($this, [self::REJECTED, self::CANCELLED], true);
    }

    /**
     * Whether the vendor has accepted and not yet dispatched.
     */
    public function isInFulfilment(): bool
    {
        return in_array($this, self::inFulfilment(), true);
    }

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::AWAITING => 'amber',
            self::ACCEPTED => 'blue',
            self::IN_PRODUCTION => 'violet',
            self::DISPATCHED => 'indigo',
            self::DELIVERED => 'green',
            self::REJECTED, self::CANCELLED => 'red',
        };
    }
}
