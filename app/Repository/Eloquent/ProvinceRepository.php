<?php

namespace App\Repository\Eloquent;

use App\Models\Province;
use App\Repository\ProvinceRepositoryInterface;

class ProvinceRepository extends BaseRepository implements ProvinceRepositoryInterface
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
    public function __construct(Province $model)
    {
        $this->model = $model;
    }
}
