<?php

namespace App\Repository\Eloquent;

use App\Models\Options;
use App\Repository\OptionsRepositoryInterface;

class OptionsRepository extends BaseRepository implements OptionsRepositoryInterface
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
    public function __construct(Options $model)
    {
        $this->model = $model;
    }
}
