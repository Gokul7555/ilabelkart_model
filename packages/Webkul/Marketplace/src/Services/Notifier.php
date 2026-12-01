<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Support\Facades\Notification;
use Webkul\Marketplace\Models\SubOrder;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Notifications\AdminUpdate;
use Webkul\Marketplace\Notifications\BuyerUpdate;
use Webkul\Marketplace\Notifications\CustomerUpdate;
use Webkul\Marketplace\Notifications\VendorUpdate;

class Notifier
{
    /**
     * Email the vendor's owner about an event; a mail failure is reported, never thrown.
     *
     * @param  array<string, string>  $replace
     */
    public function vendor(Vendor $vendor, string $event, array $replace = [], ?string $reason = null): void
    {
        rescue(fn () => $vendor->owner?->notify(new VendorUpdate($event, $replace, $reason)));
    }

    /**
     * Email the marketplace team about an event; a mail failure is reported, never thrown.
     *
     * @param  array<string, string>  $replace
     */
    public function admin(Vendor $vendor, string $event, array $replace = []): void
    {
        $email = core()->getAdminEmailDetails()['email'];

        if (! $email) {
            return;
        }

        rescue(fn () => Notification::route('mail', $email)->notify(new AdminUpdate($event, $vendor, $replace)));
    }

    /**
     * Email the buyer about their sub-order; a mail failure is reported, never thrown.
     *
     * @param  array<string, string>  $replace
     */
    public function buyer(SubOrder $subOrder, string $event, array $replace = []): void
    {
        rescue(fn () => Notification::route('mail', $subOrder->customer_email)->notify(new BuyerUpdate($event, $subOrder, $replace)));
    }

    /**
     * Email a buyer about something other than a sub-order, such as a quote; a mail failure is reported, never thrown.
     *
     * @param  array<string, string>  $replace
     */
    public function customer(string $email, string $event, string $url, array $replace = []): void
    {
        rescue(fn () => Notification::route('mail', $email)->notify(new CustomerUpdate($event, $url, $replace)));
    }
}
