<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Customer\Models\CustomerProxy;
use Webkul\Marketplace\Contracts\Rfq as RfqContract;
use Webkul\Marketplace\Enums\RfqStatus;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;
use Webkul\Sales\Models\OrderProxy;

class Rfq extends Model implements RfqContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'print_method',
        'finish',
        'colors',
        'description',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_rfqs';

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
        'status' => RfqStatus::class,
        'artwork' => 'array',
        'needed_by' => 'date',
        'expires_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    /**
     * The buyer who asked for quotes.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(CustomerProxy::modelClass());
    }

    /**
     * The vendors the request was sent to.
     */
    public function invites(): HasMany
    {
        return $this->hasMany(RfqInviteProxy::modelClass());
    }

    /**
     * The quotes vendors sent.
     */
    public function quotes(): HasMany
    {
        return $this->hasMany(RfqQuoteProxy::modelClass());
    }

    /**
     * The quote the buyer accepted.
     */
    public function acceptedQuote(): BelongsTo
    {
        return $this->belongsTo(RfqQuoteProxy::modelClass(), 'accepted_quote_id');
    }

    /**
     * The order the accepted quote became.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderProxy::modelClass());
    }

    /**
     * The size as shown to people, width by height.
     */
    public function sizeLabel(): string
    {
        return $this->width_mm.' × '.$this->height_mm.' mm';
    }
}
