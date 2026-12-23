<?php

namespace App\Repository\Eloquent;

use App\Models\Slide;
use App\Repository\SlideRepositoryInterface;

class SlideRepository extends BaseRepository implements SlideRepositoryInterface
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
    public function __construct(Slide $model)
    {
        $this->model = $model;
    }
}
