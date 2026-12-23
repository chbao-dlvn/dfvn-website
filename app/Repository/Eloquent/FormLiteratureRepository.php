<?php

namespace App\Repository\Eloquent;

use App\Models\User;
use App\Models\FormLiterature;
use App\Repository\FormLiteratureRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class FormLiteratureRepository extends BaseRepository implements FormLiteratureRepositoryInterface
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
    public function __construct(FormLiterature $model)
    {
        $this->model = $model;
    }

    public function getNodeIdBigest()
    {
        return  $this->model
            ->select([
                'dfvn_formsliterature.nid',
            ])
            ->orderByDesc('dfvn_formsliterature.nid')
            ->limit(1)->first();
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
