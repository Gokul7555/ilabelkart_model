<?php

namespace Webkul\Marketplace\Services\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsGateway implements SmsGateway
{
    /**
     * Write the message to the application log until an SMS provider is bound.
     */
    public function send(string $mobile, string $message): void
    {
        Log::info('Marketplace SMS', ['mobile' => $mobile, 'message' => $message]);
    }
}
