<?php

namespace App\Repository\Eloquent;

use App\Enums\EnumCommon;
use App\Models\User;
use App\Models\InformationDisclosure;
use App\Repository\InformationDisclosureRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InformationDisclosureRepository extends BaseRepository implements InformationDisclosureRepositoryInterface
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
    public function __construct(InformationDisclosure $model)
    {
        $this->model = $model;
    }

    public function getListInfomationDisclosure($lang = '', $paginate = 6, $cateInfomationDisclo = '', $search = '', $cate = 'All', $year = 'All')
    {
        $query = $this->model
            ->select([
                'dfvn_infomation_disclosure.*',
                'dfvn_infomation_disclosure_detail.*'
            ])
            ->join('dfvn_infomation_disclosure_detail', 'dfvn_infomation_disclosure.id', '=', 'dfvn_infomation_disclosure_detail.infomation_disclosure_id')
            ->where('dfvn_infomation_disclosure.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('dfvn_infomation_disclosure_detail.language_id', '=',  $lang);

        if (!empty($cateInfomationDisclo)) {
            $query = $query->where('dfvn_infomation_disclosure.category_infomation_disclo', '=', $cateInfomationDisclo);
        }

        if (!empty($search)) {
            $query = $query->where('dfvn_infomation_disclosure_detail.name', 'like', "%$search%");
        }

        if (!empty($cate) && $cate != 'All') {

            $query = $query->where('dfvn_infomation_disclosure.disclosure_categor_value', '=', $cate);
        }

        if (!empty($year) && $year != 'All') {
            $query = $query->where('dfvn_infomation_disclosure.disclosure_year', $year);
        }

        $data = $query->orderByDesc('dfvn_infomation_disclosure.document_date')->paginate($paginate);
        return  $data;
    }

    public function getNodeIdBigest()
    {
        return  $this->model
            ->select([
                'dfvn_infomation_disclosure.nid',
            ])
            ->orderByDesc('dfvn_infomation_disclosure.nid')
            ->limit(1)->first();
    }

    public function getInfomationDisclosurebyNodeId($nodeId, $lang = '')
    {

        $query = $this->model
            ->select([
                'dfvn_infomation_disclosure.*',
            ])
            ->where('dfvn_infomation_disclosure.nid', '=', $nodeId);

        if (!empty($lang)) {
            $query = $query->where('dfvn_infomation_disclosure.langcode', '=', $lang);
        }

        $data = $query->first();
        return $data;
    }

    public function getInfomationDisclosureDetailbyId($Id,$lang){

        $data = DB::table('dfvn_infomation_disclosure')
        ->select([
            'dfvn_infomation_disclosure.*',
            'dfvn_infomation_disclosure_detail.name as name',
            'dfvn_infomation_disclosure_detail.body_info_disclosure_value as body_info_disclosure_value',
            'dfvn_infomation_disclosure_detail.body_info_disclosure_summary as body_info_disclosure_summary',
            'dfvn_infomation_disclosure_detail.document_uri as document_uri',
        ])
        ->join('dfvn_infomation_disclosure_detail', 'dfvn_infomation_disclosure.id', '=', 'dfvn_infomation_disclosure_detail.infomation_disclosure_id')
        ->where('dfvn_infomation_disclosure.id', '=', $Id)
        ->where('dfvn_infomation_disclosure_detail.language_id', '=', $lang)
        ->where('dfvn_infomation_disclosure.status', '=', EnumCommon::STATUS_ACTIVE)
        ->get()->first();

        return $data;
    }

    public function deleteInfomationDisclosurebyNodeId($nodeId)
    {
        $this->model->where('dfvn_infomation_disclosure.nid', '=', $nodeId)->delete();
    }


    public function search($arrWord)
    {
        $query = $this->model
            ->select([
                'dfvn_infomation_disclosure.*',
                'dfvn_infomation_disclosure_detail.*'
            ])
            ->join('dfvn_infomation_disclosure_detail', 'dfvn_infomation_disclosure.id', '=', 'dfvn_infomation_disclosure_detail.infomation_disclosure_id');
        // ->where('dfvn_infomation_disclosure_detail.name', 'like', "%$arrWord%");

        foreach ($arrWord as $keyWord => $word) {
            if (!empty($word)) {
                $query = $query->orWhere('dfvn_infomation_disclosure_detail.name', 'like', "%$word%");
            }
        }

        return $query;
    }

    public function update(int $modelId, array $payload): bool
    {
        $payload['updated_by'] = Auth::id();
        $model = $this->findById($modelId);

        if(!empty($model->logs))
            $tmp = json_decode($model->logs);
        else{

            $user = User::where('id', $model->created_by)->first();
            if($user)
                $tmp[] = [
                    'id_customer' => $model->created_by,
                    'name' => $user->name,
                    'email' => $user->email,
                    'date' => date('d/m/Y H:i:s',strtotime($model->created_at)),
                    'type' => 'create',
                ];
        }

        $tmp[] = [
            'id_customer' => $payload['updated_by'],
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'date' => date('d/m/Y H:i:s'),
            'type' => isset($payload['typeLog']) ? $payload['typeLog'] : 'edit',
        ];

        $payload['logs'] = json_encode($tmp);

        return $model->update($payload);
    }
}
