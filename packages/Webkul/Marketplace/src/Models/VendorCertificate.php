<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\VendorCertificate as VendorCertificateContract;
use Webkul\Marketplace\Enums\CertificateType;
use Webkul\Marketplace\Enums\ReviewStatus;

class VendorCertificate extends Model implements VendorCertificateContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_certificates';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'type',
        'number',
        'issued_on',
        'expires_on',
        'path',
        'original_name',
        'status',
        'rejection_reason',
        'expiry_notified_at',
        'reviewed_at',
        'reviewed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => CertificateType::class,
        'status' => ReviewStatus::class,
        'issued_on' => 'date',
        'expires_on' => 'date',
        'expiry_notified_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    /**
     * The vendor the certificate belongs to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * Whether the certificate expires within the given number of days.
     */
    public function expiresWithin(int $days): bool
    {
        return $this->status !== ReviewStatus::EXPIRED
            && $this->expires_on->lte(now()->startOfDay()->addDays($days));
    }

    /**
     * The whole days left until the certificate expires, never negative.
     */
    public function daysLeft(): int
    {
        return max(0, (int) now()->startOfDay()->diffInDays($this->expires_on, false));
    }
}
