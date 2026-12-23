<?php

namespace App\Repository\Eloquent;

use App\Models\Layout;
use App\Repository\LayoutRepositoryInterface;

class LayoutRepository extends BaseRepository implements LayoutRepositoryInterface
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
    public function __construct(Layout $model)
    {
        $this->model = $model;
    }
}
