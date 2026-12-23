<?php

namespace App\Repository\Eloquent;

use App\Models\FormCarrer;
use App\Repository\FormCareerRepositoryInterface;

class FormCareerRepository extends BaseRepository implements FormCareerRepositoryInterface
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
    public function __construct(FormCarrer $model)
    {
        $this->model = $model;
    }
}
