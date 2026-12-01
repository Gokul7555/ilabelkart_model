<?php

namespace Webkul\Marketplace\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Webkul\Marketplace\Models\SubOrder;

class BuyerUpdate extends Notification
{
    /**
     * Create a new notification about a change to the buyer's sub-order.
     *
     * @param  string  $event  The key under marketplace::app.notifications.buyer.
     * @param  array<string, string>  $replace
     */
    public function __construct(
        public string $event,
        public SubOrder $subOrder,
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
        $replace = array_merge([
            'number' => $this->subOrder->increment_id,
            'vendor' => $this->subOrder->vendor->company_name,
        ], $this->replace);

        $message = (new MailMessage)
            ->subject(trans("marketplace::app.notifications.buyer.{$this->event}.subject", $replace))
            ->line(trans("marketplace::app.notifications.buyer.{$this->event}.line", $replace));

        if ($this->subOrder->customer_id) {
            $message->action(trans('marketplace::app.notifications.view-order'), route('shop.customers.account.orders.view', $this->subOrder->order_id));
        }

        return $message;
    }
}
