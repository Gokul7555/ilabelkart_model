<?php

namespace Webkul\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Category\Models\CategoryProxy;
use Webkul\Marketplace\Contracts\CommissionRule as CommissionRuleContract;

class CommissionRule extends Model implements CommissionRuleContract
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'marketplace_commission_rules';

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = ['category_id', 'rate'];

    /**
     * The category the rate applies to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryProxy::modelClass());
    }
}
