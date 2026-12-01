<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\SubOrderItem as SubOrderItemContract;
use Webkul\Sales\Models\OrderItemProxy;

class SubOrderItem extends Model implements SubOrderItemContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_sub_order_items';

    /**
     * The attributes that are not mass assignable.
     *
     * @var string[]
     */
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * The sub-order the line belongs to.
     */
    public function subOrder(): BelongsTo
    {
        return $this->belongsTo(SubOrderProxy::modelClass());
    }

    /**
     * The buyer's order line.
     */
    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItemProxy::modelClass());
    }

    /**
     * The vendor listing that was ordered.
     */
    public function vendorProduct(): BelongsTo
    {
        return $this->belongsTo(VendorProductProxy::modelClass());
    }
}
