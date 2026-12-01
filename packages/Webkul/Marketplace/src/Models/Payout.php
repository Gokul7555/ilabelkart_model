<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Marketplace\Contracts\Payout as PayoutContract;
use Webkul\Marketplace\Enums\PayoutStatus;
use Webkul\User\Models\AdminProxy;

class Payout extends Model implements PayoutContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_payouts';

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
        'status' => PayoutStatus::class,
        'period_end' => 'date',
        'held_at' => 'datetime',
        'released_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * The vendor being paid.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The settlement lines the payout adds up.
     */
    public function lines(): HasMany
    {
        return $this->hasMany(SettlementLineProxy::modelClass());
    }

    /**
     * The admin who released the payment.
     */
    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(AdminProxy::modelClass(), 'released_by');
    }

    /**
     * The admin who recorded the bank transfer.
     */
    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(AdminProxy::modelClass(), 'paid_by');
    }
}
