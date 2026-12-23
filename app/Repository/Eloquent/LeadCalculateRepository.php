<?php

namespace App\Repository\Eloquent;

use App\Models\LeadCalculate;
use App\Repository\LeadCalculateRepositoryInterface;

class LeadCalculateRepository extends BaseRepository implements LeadCalculateRepositoryInterface
{
    /**
     * @var Model
     */
    protected $model;

    /**
     * BaseRepository constructor.
     *
     * @param Model $model
     */
    public function __construct(LeadCalculate $model)
    {
        $this->model = $model;
    }
}
