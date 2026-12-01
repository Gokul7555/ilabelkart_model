<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\RfqQuote as RfqQuoteContract;
use Webkul\Marketplace\Enums\QuoteStatus;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;

class RfqQuote extends Model implements RfqQuoteContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = ['note'];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_rfq_quotes';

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
        'status' => QuoteStatus::class,
        'valid_until' => 'date',
    ];

    /**
     * The request being quoted.
     */
    public function rfq(): BelongsTo
    {
        return $this->belongsTo(RfqProxy::modelClass());
    }

    /**
     * The quoting vendor.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The quote's total for the requested quantity.
     */
    public function total(): float
    {
        return round((float) $this->unit_price * $this->rfq->quantity, 2);
    }

    /**
     * Whether the buyer can still accept the quote today.
     */
    public function isValid(): bool
    {
        return $this->status === QuoteStatus::SUBMITTED
            && $this->valid_until->endOfDay()->isFuture();
    }
}
