<?php

namespace Webkul\Marketplace\Enums;

enum ComplaintStatus: string
{
    case RAISED = 'raised';
    case DISPUTED = 'disputed';
    case RESOLVED = 'resolved';
    case REJECTED = 'rejected';

    /**
     * The statuses in which the complaint still needs a decision.
     *
     * @return self[]
     */
    public static function open(): array
    {
        return [self::RAISED, self::DISPUTED];
    }

    /**
     * Whether the complaint still needs a decision.
     */
    public function isOpen(): bool
    {
        return in_array($this, self::open(), true);
    }

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::RAISED => 'amber',
            self::DISPUTED => 'orange',
            self::RESOLVED => 'green',
            self::REJECTED => 'red',
        };
    }
}
