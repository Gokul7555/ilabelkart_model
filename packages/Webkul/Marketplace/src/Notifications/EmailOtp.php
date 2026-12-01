<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailOtp extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(public string $code) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(trans('marketplace::app.notifications.otp.subject'))
            ->line(trans('marketplace::app.notifications.otp.line', ['code' => $this->code]))
            ->line(trans('marketplace::app.notifications.otp.expiry', ['minutes' => config('marketplace.otp.ttl_minutes')]));
    }
}
