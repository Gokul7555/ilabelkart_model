<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\Complaint as ComplaintContract;
use Webkul\Marketplace\Enums\ComplaintStatus;
use Webkul\User\Models\AdminProxy;

class Complaint extends Model implements ComplaintContract
{
    /**
     * The reasons a buyer can raise an issue for.
     */
    public const REASONS = ['wrong_size', 'print_quality', 'damaged', 'short_quantity', 'other'];

    /**
     * The outcomes a buyer can ask for, and a vendor or admin can grant.
     */
    public const RESOLUTIONS = ['refund', 'reprint'];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_complaints';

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
        'status' => ComplaintStatus::class,
        'photos' => 'array',
        'respond_by' => 'datetime',
        'vendor_responded_at' => 'datetime',
        'escalated_at' => 'datetime',
        'resolved_at' => 'datetime',
        'refunded_at' => 'datetime',
        'reprint_dispatched_at' => 'datetime',
    ];

    /**
     * The sub-order the complaint is about.
     */
    public function subOrder(): BelongsTo
    {
        return $this->belongsTo(SubOrderProxy::modelClass());
    }

    /**
     * The vendor who must respond.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The admin who decided a disputed complaint.
     */
    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(AdminProxy::modelClass(), 'decided_by');
    }

    /**
     * Whether the vendor still has to respond before the complaint goes to an admin.
     */
    public function awaitsVendor(): bool
    {
        return $this->status === ComplaintStatus::RAISED;
    }
}
