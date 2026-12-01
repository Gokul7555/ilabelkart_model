<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\SettlementLine as SettlementLineContract;

class SettlementLine extends Model implements SettlementLineContract
{
    /**
     * A line earned by a delivered sub-order.
     */
    public const TYPE_ORDER = 'order';

    /**
     * A manual credit or debit entered by an admin.
     */
    public const TYPE_ADJUSTMENT = 'adjustment';

    /**
     * A deduction for a refund granted on a complaint after delivery.
     */
    public const TYPE_REFUND = 'refund';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_settlement_lines';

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
        'eligible_at' => 'datetime',
    ];

    /**
     * The vendor the line is owed to or deducted from.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The delivered sub-order the line settles.
     */
    public function subOrder(): BelongsTo
    {
        return $this->belongsTo(SubOrderProxy::modelClass());
    }

    /**
     * The payout the line was paid in.
     */
    public function payout(): BelongsTo
    {
        return $this->belongsTo(PayoutProxy::modelClass());
    }
}
