<?php

namespace App\Repository\Eloquent;

use App\Models\Page;
use App\Repository\PagesRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Schema;

class PagesRepository extends BaseRepository implements PagesRepositoryInterface
{
    public function __construct(Page $model)
    {
        $this->model = $model;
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

//        $attributes = array_keys($model->getOriginal());
//        if(!in_array('logs',$attributes))
//        {
//            Schema::table('pages', function ($table) {
//                $table->text('logs')->nullable()->create();
//            });
//        }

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
