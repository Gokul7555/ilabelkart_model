<?php

namespace Webkul\Marketplace\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Marketplace\Contracts\CommissionRule;

class CommissionRuleRepository extends Repository
{
    /**
     * Specify the model class name.
     */
    public function model(): string
    {
        return CommissionRule::class;
    }

    /**
     * Commission rates keyed by category id.
     *
     * @return array<int, float>
     */
    public function ratesByCategory(): array
    {
        return $this->model->newQuery()->pluck('rate', 'category_id')->map(fn ($rate) => (float) $rate)->all();
    }
}
