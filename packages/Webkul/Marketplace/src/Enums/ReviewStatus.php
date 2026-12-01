<?php

namespace Webkul\Marketplace\Enums;

enum ReviewStatus: string
{
    case PENDING = 'pending';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';
    case EXPIRED = 'expired';

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::VERIFIED => 'green',
            self::PENDING => 'amber',
            self::REJECTED, self::EXPIRED => 'red',
        };
    }
}
