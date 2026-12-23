<?php

namespace App\Repository\Eloquent;

use App\Models\User;
use App\Models\FundDocument;
use App\Repository\FundDocumentRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class FundDocumentRepository extends BaseRepository implements FundDocumentRepositoryInterface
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
    public function __construct(FundDocument $model)
    {
        $this->model = $model;
    }

    public function getListFundDocument($lang = 'vi', $paginate = 6, $search = '', $cate = 'All', $year = 'All')
    {
        $query = $this->model
            ->select([
                'dfvn_fund_document.*',
            ])
            ->where('dfvn_fund_document.langcode', 'like', $lang)
            ->where('dfvn_fund_document.deleted', 0);

        if (!empty($search)) {
            $query = $query->where('dfvn_fund_document.title', 'like', "%$search%");
        }

        if (!empty($cate) && $cate != 'All') {
            $query = $query->where('dfvn_fund_document.field_fund_document_category_id', '=', $cate);
        }

        if (!empty($year) && $year != 'All') {
            $query = $query->where('dfvn_fund_document.field_fund_document_year', $year);
        }

        $data = $query->orderByDesc('dfvn_fund_document.nid')->paginate($paginate);
        return  $data;
    }

    public function getNodeIdBigest()
    {
        return  $this->model
            ->select([
                'dfvn_fund_document.nid',
            ])
            ->orderByDesc('dfvn_fund_document.nid')
            ->limit(1)->first();
    }

    public function getFundDocumentbyNodeId($nodeId, $lang = '')
    {

        $query = $this->model
            ->select([
                'dfvn_fund_document.*',
            ])
            ->where('dfvn_fund_document.nid', '=', $nodeId);

        if (!empty($lang)) {
            $query = $query->where('dfvn_fund_document.langcode', '=', $lang);
        }

        $data = $query->first();
        return $data;
    }

    public function deleteFundDocumentbyNodeId($nodeId)
    {
        $this->model->where('dfvn_fund_document.nid', '=', $nodeId)->delete();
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
