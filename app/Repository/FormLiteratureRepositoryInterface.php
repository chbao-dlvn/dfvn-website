<?php

namespace App\Repository;

interface FormLiteratureRepositoryInterface extends EloquentRepositoryInterface {
    public function getNodeIdBigest();
}
