<?php

namespace App\Repository;

interface FundDocumentRepositoryInterface extends EloquentRepositoryInterface
{
    public function getListFundDocument($lang = 'vi', $paginate = 6, $search = '', $cate = 'All', $year = 'All');
    public function getNodeIdBigest();
    public function getFundDocumentbyNodeId($nodeId, $lang = 'vi');
    public function deleteFundDocumentbyNodeId($nodeId);
}
