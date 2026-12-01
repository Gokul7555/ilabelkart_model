<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Webkul\Marketplace\Contracts\VendorUser as VendorUserContract;
use Webkul\Marketplace\Enums\VendorUserRole;
use Webkul\Marketplace\Notifications\VendorResetPassword;

class VendorUser extends Authenticatable implements CanResetPasswordContract, VendorUserContract
{
    use CanResetPassword, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'name',
        'email',
        'mobile',
        'password',
        'role',
        'is_active',
        'email_verified_at',
        'mobile_verified_at',
        'last_login_at',
    ];

    /**
     * The attributes hidden from serialization.
     *
     * @var string[]
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'role' => VendorUserRole::class,
        'is_active' => 'boolean',
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
        'mobile_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /**
     * The vendor the user belongs to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * Whether both the email address and the mobile number are verified.
     */
    public function isFullyVerified(): bool
    {
        return $this->email_verified_at !== null
            && $this->mobile_verified_at !== null;
    }

    /**
     * Whether the user owns the vendor account.
     */
    public function isOwner(): bool
    {
        return $this->role === VendorUserRole::OWNER;
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new VendorResetPassword($token));
    }
}
