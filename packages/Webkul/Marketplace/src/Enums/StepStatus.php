<?php

namespace Webkul\Marketplace\Enums;

enum StepStatus: string
{
    case NOT_STARTED = 'not_started';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';
    case LOCKED = 'locked';

    /**
     * The pill tone used to render the step status.
     */
    public function tone(): string
    {
        return match ($this) {
            self::DONE => 'green',
            self::IN_PROGRESS => 'amber',
            default => 'grey',
        };
    }
}
