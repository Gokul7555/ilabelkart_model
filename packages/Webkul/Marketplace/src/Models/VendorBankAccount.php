<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\VendorBankAccount as VendorBankAccountContract;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;

class VendorBankAccount extends Model implements VendorBankAccountContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'branch',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_bank_accounts';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'account_holder',
        'account_number',
        'account_last4',
        'ifsc',
        'bank_name',
        'branch',
        'status',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    /**
     * The attributes hidden from serialization.
     *
     * @var string[]
     */
    protected $hidden = [
        'account_number',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'account_number' => 'encrypted',
        'status' => ReviewStatus::class,
        'reviewed_at' => 'datetime',
    ];

    /**
     * The vendor the account belongs to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The account number with all but the last four digits masked.
     */
    public function maskedNumber(): string
    {
        return 'XXXX XXXX '.$this->account_last4;
    }
}
