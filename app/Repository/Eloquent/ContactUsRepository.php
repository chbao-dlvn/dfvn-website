<?php

namespace App\Repository\Eloquent;

use App\Models\ContactUs;
use App\Repository\ContactUsRepositoryInterface;

class ContactUsRepository extends BaseRepository implements ContactUsRepositoryInterface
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
    public function __construct(ContactUs $model)
    {
        $this->model = $model;
    }
}
