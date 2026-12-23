<?php

namespace App\Repository\Eloquent;

use App\Models\Searchs;
use App\Repository\SearchsRepositoryInterface;

class SearchsRepository extends BaseRepository implements SearchsRepositoryInterface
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
    public function __construct(Searchs $model)
    {
        $this->model = $model;
    }
}
