<?php

namespace App\Repository\Eloquent;

use App\Models\Banner;
use App\Repository\BannerRepositoryInterface;

class BannerRepository extends BaseRepository implements BannerRepositoryInterface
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
    public function __construct(Banner $model)
    {
        $this->model = $model;
    }
}
