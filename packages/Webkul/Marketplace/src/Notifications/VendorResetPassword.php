<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorResetPassword extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(public string $token) {}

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
            ->subject(trans('marketplace::app.notifications.reset-password.subject'))
            ->line(trans('marketplace::app.notifications.reset-password.line'))
            ->action(trans('marketplace::app.notifications.reset-password.action'), route('marketplace.password.reset', [
                'token' => $this->token,
                'email' => $notifiable->email,
            ]));
    }
}
