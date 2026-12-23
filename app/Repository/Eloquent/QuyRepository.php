<?php

namespace App\Repository\Eloquent;

use App\Models\Quys;
use App\Models\User;
use App\Repository\QuyRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
class QuyRepository extends BaseRepository implements QuyRepositoryInterface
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
    public function __construct(Quys $model)
    {
        $this->model = $model;
    }

    /**
     * Update existing model.
     *
     * @param array $payload
     * @return bool
     */
    public function create(array $payload): Model
    {
//        $model = $this->all()->first();
//        $attributes = array_keys($model->getOriginal());
//        if(!in_array('logs',$attributes))
//        {
//            Schema::table('quys', function ($table) {
//                $table->text('logs')->nullable()->create();
//            });
//        }
//
//        $tmp[] = [
//            'id_customer' => Auth::user()->id,
//            'name' => Auth::user()->name,
//            'email' => Auth::user()->email,
//            'date' => date('d/m/Y H:i:s'),
//            'type' => 'create',
//        ];
//        $payload['logs'] = json_encode($tmp);
        return $this->model->create($payload);
    }

    /**
     * Update existing model.
     *
     * @param int $modelId
     * @param array $payload
     * @return bool
     */
    public function update(int $modelId, array $payload): bool
    {

        $payload['updated_by'] = Auth::id();
        $model = $this->findById($modelId);

        $attributes = array_keys($model->getOriginal());
        if(!in_array('logs',$attributes))
        {
            Schema::table('quys', function ($table) {
                $table->text('logs')->nullable()->create();
            });
        }

        if(!empty($model->logs))
            $tmp = json_decode($model->logs);
        else{

            $tmp[] = [
                'id_customer' => $model->created_by,
                'name' => "",
                'email' => "",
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
