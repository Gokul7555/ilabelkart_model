<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VendorUpdate extends Notification
{
    /**
     * Create a new notification for a review outcome, an expiry or any other vendor-facing event.
     *
     * @param  string  $event  The key under marketplace::app.notifications.vendor.
     * @param  array<string, string>  $replace
     */
    public function __construct(
        public string $event,
        public array $replace = [],
        public ?string $reason = null,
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
        $message = (new MailMessage)
            ->subject(trans("marketplace::app.notifications.vendor.{$this->event}.subject", $this->replace))
            ->greeting(trans('marketplace::app.notifications.greeting', ['name' => $notifiable->name]))
            ->line(trans("marketplace::app.notifications.vendor.{$this->event}.line", $this->replace));

        if ($this->reason) {
            $message->line(trans('marketplace::app.notifications.reason', ['reason' => $this->reason]));
        }

        return $message->action(trans('marketplace::app.notifications.open-dashboard'), route('vendor.dashboard.index'));
    }
}
