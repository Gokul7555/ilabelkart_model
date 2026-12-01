<?php

namespace Webkul\Marketplace\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Checkout\Facades\Cart;
use Webkul\Customer\Contracts\Customer;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Enums\QuoteStatus;
use Webkul\Marketplace\Enums\RfqStatus;
use Webkul\Marketplace\Exceptions\ActionNotAllowed;
use Webkul\Marketplace\Models\Rfq;
use Webkul\Marketplace\Models\RfqQuote;
use Webkul\Marketplace\Models\Vendor;
use Webkul\Marketplace\Models\VendorProduct;
use Webkul\Marketplace\Repositories\RfqRepository;
use Webkul\Marketplace\Repositories\VendorProductRepository;

class RfqService
{
    /**
     * Create a new service instance.
     */
    public function __construct(
        protected RfqRepository $rfqRepository,
        protected VendorProductRepository $vendorProductRepository,
        protected RfqMatcher $rfqMatcher,
        protected ProductPublisher $productPublisher,
        protected MarketplaceSettings $settings,
        protected Notifier $notifier,
    ) {}

    /**
     * Create a request and send it to every vendor whose capabilities match.
     *
     * @param  UploadedFile[]  $artwork
     */
    public function create(Customer $customer, array $data, array $artwork): Rfq
    {
        $rfq = DB::transaction(function () use ($customer, $data, $artwork) {
            $rfq = $this->rfqRepository->create(array_merge($data, [
                'reference' => 'RFQ-'.now()->format('ymd').'-'.strtoupper(substr(uniqid(), -5)),
                'customer_id' => $customer->id,
                'status' => RfqStatus::OPEN,
                'expires_at' => now()->addDays($this->settings->rfqExpiryDays()),
                'artwork' => [],
            ]));

            $rfq->update(['artwork' => array_map(
                fn (UploadedFile $file) => [
                    'path' => $file->store("marketplace/rfqs/{$rfq->id}/artwork", 'local'),
                    'name' => $file->getClientOriginalName(),
                ],
                $artwork
            )]);

            foreach ($this->rfqMatcher->vendorsFor($rfq) as $vendor) {
                $rfq->invites()->create(['vendor_id' => $vendor->id]);
            }

            return $rfq;
        });

        Event::dispatch('marketplace.rfq.create.after', $rfq);

        foreach ($rfq->invites()->with('vendor.owner')->get() as $invite) {
            $this->notifier->vendor($invite->vendor, 'rfq-invited', [
                'reference' => $rfq->reference,
                'quantity' => number_format($rfq->quantity),
                'date' => $rfq->expires_at->toFormattedDateString(),
            ]);
        }

        return $rfq;
    }

    /**
     * Submit or update the vendor's quote on a request it was invited to.
     *
     * @param  array{unit_price: float, lead_time_days: int, valid_days: int, note: ?string}  $data
     *
     * @throws ActionNotAllowed
     */
    public function submitQuote(Rfq $rfq, Vendor $vendor, array $data): RfqQuote
    {
        $this->guardReceiving($rfq);

        $invite = $rfq->invites()->where('vendor_id', $vendor->id)->first();

        if (! $invite) {
            throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.not-invited'));
        }

        $isNew = ! $rfq->quotes()->where('vendor_id', $vendor->id)->exists();

        $quote = $rfq->quotes()->updateOrCreate(['vendor_id' => $vendor->id], [
            'unit_price' => $data['unit_price'],
            'lead_time_days' => $data['lead_time_days'],
            'valid_until' => now()->addDays($data['valid_days'])->toDateString(),
            'note' => $data['note'] ?? null,
            'status' => QuoteStatus::SUBMITTED,
        ]);

        $invite->update(['passed_at' => null, 'pass_reason' => null]);

        $rfq->update(['status' => RfqStatus::QUOTED]);

        $this->notifier->customer($rfq->customer->email, $isNew ? 'quote-received' : 'quote-updated', route('marketplace.rfqs.show', $rfq->id), [
            'reference' => $rfq->reference,
            'vendor' => $vendor->company_name,
        ]);

        return $quote;
    }

    /**
     * Record that the vendor will not quote.
     *
     * @throws ActionNotAllowed
     */
    public function pass(Rfq $rfq, Vendor $vendor, ?string $reason): void
    {
        $this->guardReceiving($rfq);

        $invite = $rfq->invites()->where('vendor_id', $vendor->id)->first() ?? throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.not-invited'));

        $rfq->quotes()->where('vendor_id', $vendor->id)->update(['status' => QuoteStatus::WITHDRAWN->value]);

        $invite->update(['passed_at' => now(), 'pass_reason' => $reason]);
    }

    /**
     * Accept a quote: create the buyer-only product at the quoted price, decline the other quotes and fill the cart.
     *
     * @throws ActionNotAllowed
     */
    public function accept(Rfq $rfq, RfqQuote $quote): void
    {
        $this->guardReceiving($rfq);

        if (
            $quote->rfq_id !== $rfq->id
            || ! $quote->isValid()
        ) {
            throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.quote-not-valid'));
        }

        if (! $quote->vendor->status->canSell()) {
            throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.vendor-inactive'));
        }

        DB::transaction(function () use ($rfq, $quote) {
            $listing = $this->vendorProductRepository->create([
                'vendor_id' => $quote->vendor_id,
                'source' => VendorProduct::SOURCE_QUOTE,
                'rfq_quote_id' => $quote->id,
                'sku' => $rfq->reference,
                'name' => trans('marketplace::app.rfq.product-name', [
                    'type' => trans('marketplace::app.label-types.'.$rfq->label_type),
                    'size' => $rfq->sizeLabel(),
                    'reference' => $rfq->reference,
                ]),
                'label_type' => $rfq->label_type,
                'material' => $rfq->material,
                'size' => $rfq->sizeLabel(),
                'finish' => $rfq->finish,
                'description' => $rfq->description,
                'moq' => $rfq->quantity,
                'price_tiers' => [['qty' => $rfq->quantity, 'price' => (float) $quote->unit_price]],
                'stock' => $rfq->quantity,
                'reorder_level' => 0,
                'lead_time_days' => $quote->lead_time_days,
                'status' => ProductStatus::LIVE,
                'reviewed_at' => now(),
            ]);

            $this->productPublisher->publish($listing);

            $quote->update(['status' => QuoteStatus::ACCEPTED]);

            $rfq->quotes()->whereKeyNot($quote->id)->where('status', QuoteStatus::SUBMITTED->value)->update(['status' => QuoteStatus::DECLINED->value]);

            $rfq->update(['status' => RfqStatus::ACCEPTED, 'accepted_quote_id' => $quote->id]);
        });

        $replace = ['reference' => $rfq->reference];

        $this->notifier->vendor($quote->vendor, 'quote-accepted', $replace);

        foreach ($rfq->quotes()->with('vendor.owner')->where('status', QuoteStatus::DECLINED->value)->get() as $other) {
            $this->notifier->vendor($other->vendor, 'quote-declined', $replace);
        }

        $this->addToCart($rfq->fresh());
    }

    /**
     * Put the accepted quote's product in the buyer's cart, replacing any earlier copy of it.
     *
     * The quoted quantity is set on the request too, because the MOQ listener reads it from there.
     *
     * @throws ActionNotAllowed
     */
    public function addToCart(Rfq $rfq): void
    {
        if ($rfq->status !== RfqStatus::ACCEPTED) {
            throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.not-accepted'));
        }

        $listing = $this->vendorProductRepository->findOneByField('rfq_quote_id', $rfq->accepted_quote_id);

        $existing = Cart::getCart()?->items->firstWhere('product_id', $listing->product_id);

        if ($existing) {
            Cart::removeItem($existing->id);
        }

        request()->merge(['quantity' => $rfq->quantity]);

        Cart::addProduct($listing->product, [
            'product_id' => $listing->product_id,
            'quantity' => $rfq->quantity,
        ]);
    }

    /**
     * Mark the request ordered and retire its product once the buyer's order is placed.
     */
    public function markOrdered(VendorProduct $listing, int $orderId): void
    {
        $rfq = $listing->rfqQuote?->rfq;

        if (! $rfq) {
            return;
        }

        $rfq->update(['status' => RfqStatus::ORDERED, 'order_id' => $orderId]);

        $listing->update(['status' => ProductStatus::PAUSED]);

        $this->productPublisher->syncVisibility($listing);
    }

    /**
     * Close a request the buyer no longer needs.
     *
     * @throws ActionNotAllowed
     */
    public function close(Rfq $rfq): void
    {
        $this->guardReceiving($rfq);

        $rfq->update(['status' => RfqStatus::CLOSED, 'closed_at' => now()]);

        $rfq->quotes()->where('status', QuoteStatus::SUBMITTED->value)->update(['status' => QuoteStatus::DECLINED->value]);
    }

    /**
     * Expire requests nobody accepted in time; returns how many.
     */
    public function expireOverdue(): int
    {
        $count = 0;

        foreach ($this->rfqRepository->pastExpiry() as $rfq) {
            $rfq->update(['status' => RfqStatus::EXPIRED, 'closed_at' => now()]);

            $this->notifier->customer($rfq->customer->email, 'rfq-expired', route('marketplace.rfqs.show', $rfq->id), ['reference' => $rfq->reference]);

            $count++;
        }

        return $count;
    }

    /**
     * Throw unless the request is still receiving quotes.
     *
     * @throws ActionNotAllowed
     */
    protected function guardReceiving(Rfq $rfq): void
    {
        if (
            ! $rfq->status->isReceiving()
            || $rfq->expires_at->isPast()
        ) {
            throw new ActionNotAllowed(trans('marketplace::app.rfq.errors.not-receiving'));
        }
    }
}
