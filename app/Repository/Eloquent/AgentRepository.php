<?php

namespace App\Repository\Eloquent;

use App\Models\Agent;
use App\Repository\AgentRepositoryInterface;

class AgentRepository extends BaseRepository implements AgentRepositoryInterface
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
    public function __construct(Agent $model)
    {
        $this->model = $model;
    }
}
