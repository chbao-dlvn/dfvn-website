<?php

namespace App\Repository\Eloquent;

use App\Models\SearchSuggest;
use App\Repository\SearchSuggestRepositoryInterface;

class SearchSuggestRepository extends BaseRepository implements SearchSuggestRepositoryInterface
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
    public function __construct(SearchSuggest $model)
    {
        $this->model = $model;
    }
}
