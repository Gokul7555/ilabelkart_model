<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Webkul\Marketplace\Models\Vendor;

class AdminUpdate extends Notification
{
    /**
     * Create a new notification for an event the marketplace team must act on.
     *
     * @param  string  $event  The key under marketplace::app.notifications.admin.
     */
    public function __construct(
        public string $event,
        public Vendor $vendor,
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
        $replace = array_merge(['company' => $this->vendor->company_name], $this->replace);

        return (new MailMessage)
            ->subject(trans("marketplace::app.notifications.admin.{$this->event}.subject", $replace))
            ->line(trans("marketplace::app.notifications.admin.{$this->event}.line", $replace))
            ->action(trans('marketplace::app.notifications.open-vendor'), route('admin.marketplace.vendors.view', $this->vendor->id));
    }
}
