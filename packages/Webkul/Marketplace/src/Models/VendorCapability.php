<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Marketplace\Contracts\VendorCapability as VendorCapabilityContract;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;

class VendorCapability extends Model implements VendorCapabilityContract
{
    use NullsBlankAttributes;

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'max_colors',
        'min_size_mm',
        'max_size_mm',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_capabilities';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'print_methods',
        'materials',
        'machines',
        'max_colors',
        'min_size_mm',
        'max_size_mm',
        'monthly_capacity',
        'lead_time_days',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'print_methods' => 'array',
        'materials' => 'array',
        'machines' => 'array',
    ];

    /**
     * The vendor the capabilities belong to.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * Whether the capabilities needed to match orders are filled in.
     */
    public function isComplete(): bool
    {
        return ! empty($this->print_methods)
            && ! empty($this->materials)
            && $this->monthly_capacity
            && $this->lead_time_days;
    }
}
