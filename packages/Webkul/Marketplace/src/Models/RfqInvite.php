<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\RfqInvite as RfqInviteContract;

class RfqInvite extends Model implements RfqInviteContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_rfq_invites';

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
        'passed_at' => 'datetime',
    ];

    /**
     * The request the vendor was invited to quote on.
     */
    public function rfq(): BelongsTo
    {
        return $this->belongsTo(RfqProxy::modelClass());
    }

    /**
     * The invited vendor.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }
}
