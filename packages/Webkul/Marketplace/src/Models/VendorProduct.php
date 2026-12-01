<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Webkul\Category\Models\CategoryProxy;
use Webkul\Marketplace\Contracts\VendorProduct as VendorProductContract;
use Webkul\Marketplace\Enums\CertificateType;
use Webkul\Marketplace\Enums\ProductStatus;
use Webkul\Marketplace\Models\Concerns\NullsBlankAttributes;
use Webkul\Product\Models\ProductProxy;
use Webkul\User\Models\AdminProxy;

class VendorProduct extends Model implements VendorProductContract
{
    use NullsBlankAttributes;

    /**
     * A listing the vendor creates in the catalog.
     */
    public const SOURCE_CATALOG = 'catalog';

    /**
     * A one-off listing made from an accepted quote, sold only to that buyer.
     */
    public const SOURCE_QUOTE = 'quote';

    /**
     * Optional attributes stored as null when the form leaves them blank.
     *
     * @var string[]
     */
    protected array $nullIfBlank = [
        'category_id',
        'finish',
        'description',
        'required_certificate',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_vendor_products';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'vendor_id',
        'source',
        'rfq_quote_id',
        'product_id',
        'category_id',
        'sku',
        'name',
        'label_type',
        'material',
        'size',
        'finish',
        'description',
        'photos',
        'moq',
        'price_tiers',
        'stock',
        'reorder_level',
        'lead_time_days',
        'required_certificate',
        'status',
        'is_hidden',
        'review_note',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'published_at',
        'low_stock_notified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'photos' => 'array',
        'price_tiers' => 'array',
        'status' => ProductStatus::class,
        'required_certificate' => CertificateType::class,
        'is_hidden' => 'boolean',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'published_at' => 'datetime',
        'low_stock_notified_at' => 'datetime',
    ];

    /**
     * The vendor selling the product.
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(VendorProxy::modelClass());
    }

    /**
     * The storefront product published from this listing.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ProductProxy::modelClass());
    }

    /**
     * The accepted quote a one-off listing was made from.
     */
    public function rfqQuote(): BelongsTo
    {
        return $this->belongsTo(RfqQuoteProxy::modelClass());
    }

    /**
     * Whether the listing was made from an accepted quote.
     */
    public function isFromQuote(): bool
    {
        return $this->source === self::SOURCE_QUOTE;
    }

    /**
     * The storefront category the product is listed under.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryProxy::modelClass());
    }

    /**
     * The admin who last reviewed the listing.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(AdminProxy::modelClass(), 'reviewed_by');
    }

    /**
     * Whether a storefront copy of the product exists.
     */
    public function isPublished(): bool
    {
        return $this->product_id !== null;
    }

    /**
     * Whether stock is at or below the reorder level.
     */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->reorder_level;
    }

    /**
     * The price tiers ordered by quantity, as quantity/price pairs.
     *
     * @return array<int, array{qty: int, price: float}>
     */
    public function tiers(): array
    {
        return collect($this->price_tiers)
            ->map(fn ($tier) => ['qty' => (int) $tier['qty'], 'price' => (float) $tier['price']])
            ->sortBy('qty')
            ->values()
            ->all();
    }

    /**
     * The per-piece price at the minimum order quantity.
     */
    public function basePrice(): float
    {
        return $this->tiers()[0]['price'] ?? 0.0;
    }

    /**
     * Public URLs of the product photos.
     *
     * @return string[]
     */
    public function photoUrls(): array
    {
        return array_map(fn ($path) => Storage::disk('public')->url($path), $this->photos ?? []);
    }
}
