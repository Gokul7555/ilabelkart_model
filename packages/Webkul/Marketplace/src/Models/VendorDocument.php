<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\VendorDocument as VendorDocumentContract;
use Webkul\Marketplace\Enums\DocumentType;
use Webkul\Marketplace\Enums\ReviewStatus;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;

class VendorDocument extends Model implements VendorDocumentContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'number',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_documents';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'type',
        'number',
        'path',
        'original_name',
        'status',
        'rejection_reason',
        'reviewed_at',
        'reviewed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => DocumentType::class,
        'status' => ReviewStatus::class,
        'reviewed_at' => 'datetime',
    ];

    /**
     * The vendor the document belongs to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }
}
