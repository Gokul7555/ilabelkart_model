<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerUpdate extends Notification
{
    /**
     * Create a new notification about a buyer's quote request.
     *
     * @param  string  $event  The key under marketplace::app.notifications.buyer.
     * @param  array<string, string>  $replace
     */
    public function __construct(
        public string $event,
        public string $url,
        public array $replace = [],
    ) {}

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
            ->subject(trans("marketplace::app.notifications.buyer.{$this->event}.subject", $this->replace))
            ->line(trans("marketplace::app.notifications.buyer.{$this->event}.line", $this->replace))
            ->action(trans('marketplace::app.notifications.view-request'), $this->url);
    }
}
