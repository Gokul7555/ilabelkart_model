<?php

namespace Webkul\Marketplace\Services\Sms;

interface SmsGateway
{
    /**
     * Send a text message to the given mobile number.
     */
    public function send(string $mobile, string $message): void;
}
