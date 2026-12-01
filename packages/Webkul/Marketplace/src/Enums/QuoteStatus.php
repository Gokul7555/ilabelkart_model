<?php

namespace Webkul\Marketplace\Enums;

enum QuoteStatus: string
{
    case SUBMITTED = 'submitted';
    case ACCEPTED = 'accepted';
    case DECLINED = 'declined';
    case WITHDRAWN = 'withdrawn';

    /**
     * The pill tone used to render the status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::SUBMITTED => 'blue',
            self::ACCEPTED => 'green',
            self::DECLINED, self::WITHDRAWN => 'grey',
        };
    }
}
