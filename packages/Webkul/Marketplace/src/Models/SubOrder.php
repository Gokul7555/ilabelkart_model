<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\Marketplace\Contracts\SubOrder as SubOrderContract;
use Webkul\Marketplace\Enums\SubOrderStatus;
use Webkul\Sales\Models\OrderProxy;

class SubOrder extends Model implements SubOrderContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_sub_orders';

    /**
     * The attributes that are not mass assignable.
     *
     * @var string[]
     */
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => SubOrderStatus::class,
        'is_late' => 'boolean',
        'accept_by' => 'datetime',
        'accepted_at' => 'datetime',
        'promised_by' => 'datetime',
        'production_started_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'delivered_at' => 'datetime',
        'rejected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'cancel_requested_at' => 'datetime',
        'late_notified_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    /**
     * The buyer's order this sub-order was split from.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderProxy::modelClass());
    }

    /**
     * The vendor fulfilling the sub-order.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The order lines this vendor fulfils.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SubOrderItemProxy::modelClass());
    }

    /**
     * The settlement line created once the return window closed.
     */
    public function settlementLine(): HasOne
    {
        return $this->hasOne(SettlementLineProxy::modelClass());
    }

    /**
     * The buyer's complaints about the sub-order.
     */
    public function complaints(): HasMany
    {
        return $this->hasMany(ComplaintProxy::modelClass());
    }

    /**
     * Whether a cancellation request is waiting for a decision.
     */
    public function hasOpenCancelRequest(): bool
    {
        return $this->cancel_requested_at !== null
            && $this->status->isInFulfilment();
    }

    /**
     * Whether the promised date has passed without dispatch.
     */
    public function isOverdue(): bool
    {
        return $this->status->isInFulfilment()
            && $this->promised_by?->isPast();
    }
}
