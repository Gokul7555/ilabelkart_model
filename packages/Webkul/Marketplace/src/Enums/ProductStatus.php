<?php

namespace Webkul\Marketplace\Enums;

enum ProductStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case REVISION = 'revision';
    case REJECTED = 'rejected';
    case LIVE = 'live';
    case PAUSED = 'paused';

    /**
     * Whether the vendor may edit the listing in this status.
     */
    public function isEditable(): bool
    {
        return $this !== self::PENDING;
    }

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::LIVE => 'green',
            self::PENDING => 'blue',
            self::REVISION => 'amber',
            self::REJECTED => 'red',
            self::PAUSED => 'violet',
            self::DRAFT => 'grey',
        };
    }
}
