<?php

namespace Webkul\Marketplace\Enums;

enum PayoutStatus: string
{
    case IN_CYCLE = 'in_cycle';
    case PROCESSING = 'processing';
    case PAID = 'paid';
    case ON_HOLD = 'on_hold';

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::IN_CYCLE => 'blue',
            self::PROCESSING => 'violet',
            self::PAID => 'green',
            self::ON_HOLD => 'red',
        };
    }
}
