<?php

namespace App\Repository;

interface InformationDisclosureRepositoryInterface extends EloquentRepositoryInterface
{
    public function getListInfomationDisclosure($lang = '', $paginate = 6, $cateInfomationDisclo = '', $search = '', $cate = 'All', $year = 'All');
    public function getNodeIdBigest();
    public function getInfomationDisclosurebyNodeId($nodeId, $lang = 'vi');
    public function getInfomationDisclosureDetailbyId($Id, $lang);
    public function deleteInfomationDisclosurebyNodeId($nodeId);
    public function search($arrWord);
}
