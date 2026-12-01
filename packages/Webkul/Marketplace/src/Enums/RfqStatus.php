<?php

namespace Webkul\Marketplace\Enums;

enum RfqStatus: string
{
    case OPEN = 'open';
    case QUOTED = 'quoted';
    case ACCEPTED = 'accepted';
    case ORDERED = 'ordered';
    case EXPIRED = 'expired';
    case CLOSED = 'closed';

    /**
     * The statuses in which vendors may still quote and the buyer may still accept.
     *
     * @return self[]
     */
    public static function receiving(): array
    {
        return [self::OPEN, self::QUOTED];
    }

    /**
     * Whether vendors may still quote and the buyer may still accept.
     */
    public function isReceiving(): bool
    {
        return in_array($this, self::receiving(), true);
    }

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::OPEN => 'amber',
            self::QUOTED => 'blue',
            self::ACCEPTED => 'violet',
            self::ORDERED => 'green',
            self::EXPIRED, self::CLOSED => 'grey',
        };
    }
}
