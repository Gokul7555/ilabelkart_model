<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Webkul\Marketplace\Contracts\Vendor as VendorContract;
use Webkul\Marketplace\Enums\VendorStatus;
use Webkul\Marketplace\Enums\VendorUserRole;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;
use Webkul\User\Models\AdminProxy;

class Vendor extends Model implements VendorContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'commission_rate',
        'legal_name',
        'business_type',
        'gstin',
        'pan',
        'phone',
        'website',
        'address_line2',
        'about',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendors';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'company_name',
        'slug',
        'legal_name',
        'business_type',
        'gstin',
        'pan',
        'email',
        'phone',
        'website',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'pincode',
        'about',
        'status',
        'commission_rate',
        'review_note',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => VendorStatus::class,
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * The users who sign in on behalf of the vendor.
     */
    public function users(): HasMany
    {
        return $this->hasMany(VendorUserProxy::modelClass());
    }

    /**
     * The owner account that registered the vendor.
     */
    public function owner(): HasOne
    {
        return $this->hasOne(VendorUserProxy::modelClass())->where('role', VendorUserRole::OWNER->value);
    }

    /**
     * The KYC documents uploaded by the vendor.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(VendorDocumentProxy::modelClass());
    }

    /**
     * The bank account payouts are sent to.
     */
    public function bankAccount(): HasOne
    {
        return $this->hasOne(VendorBankAccountProxy::modelClass());
    }

    /**
     * The quality certificates uploaded by the vendor.
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(VendorCertificateProxy::modelClass());
    }

    /**
     * The production capabilities declared by the vendor.
     */
    public function capability(): HasOne
    {
        return $this->hasOne(VendorCapabilityProxy::modelClass());
    }

    /**
     * The products the vendor lists.
     */
    public function products(): HasMany
    {
        return $this->hasMany(VendorProductProxy::modelClass());
    }

    /**
     * The payouts made to the vendor.
     */
    public function payouts(): HasMany
    {
        return $this->hasMany(PayoutProxy::modelClass());
    }

    /**
     * The admin who last reviewed the application.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(AdminProxy::modelClass(), 'reviewed_by');
    }
}
