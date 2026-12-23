<?php

namespace App\Repository\Eloquent;

use App\Repository\EloquentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class BaseRepository implements EloquentRepositoryInterface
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
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * @param array $columns
     * @param array $relations
     * @return Collection
     */
    public function all(array $columns = ['*'], array $relations = []): Collection
    {
        return $this->model->with($relations)->get($columns);
    }


    /**
     * @param int $perPage
     * @param array $columns
     * @return mixed
     */
    public function paginate($offset = 0, $limit = 10, $filter = []) {

        $this->applyConditions($filter);
        //$this->setFilter($filter);
        if($limit == '-1')
            return $this->model->offset($offset)->take(10000000);
        //dd($this->model->toSql());

        return $this->model->offset($offset)->take($limit);
    }

    public function setFilter($filter)
    {
        if ($filter) {
            $where = [];
            foreach ($filter as $key => $val){
                foreach ($val as $key1  => $val1){
                    if(is_array($val1)){
                           if(is_array($val1[0]) && array_keys($val1[0])[0] == 'start'){
                               if(empty($val1[0]['end']))
                                   $where[] =   [$key1, '>=' , date("Y-m-d H:i:s", strtotime($val1[0]['start']))];
                               elseif(empty($val1[0]['start']))
                                   $where[] =   [$key1, '<=' , date("Y-m-d H:i:s", strtotime($val1[0]['end']))];
                               else
                                   $where[] =   [$key1, 'BETWEEN' , [date("Y-m-d H:i:s", strtotime($val1[0]['start'])), date("Y-m-d H:i:s", strtotime($val1[0]['end']))]];
                           }else{
                                $where[] =   [$key1, 'IN' , $val1];
                            }
                    }
                    else if(strpos($val1, 'RAW') !== false)
                        $where[] =   [$key1, 'RAW' , $key1 . str_replace( 'RAW' , '', $val1)];
                    else
                        $where[] =   [$key1, 'LIKE' , '%'.$val1.'%'];

                }
            }
            $this->applyConditions($where);
        }
    }

    /**
     * Get all trashed models.
     *
     * @return Collection
     */
    public function allTrashed(): Collection
    {
        return $this->model->onlyTrashed()->get();
    }

    /**
     * Find model by id.
     *
     * @param int $modelId
     * @param array $columns
     * @param array $relations
     * @param array $appends
     * @return Model
     */
    public function findById(
        int $modelId,
        array $columns = ['*'],
        array $relations = [],
        array $appends = []
    ): ?Model {
        return $this->model->select($columns)->with($relations)->findOrFail($modelId)->append($appends);
    }

    /**
     * Create a model.
     *
     * @param array $payload
     * @return Model
     */
    public function create(array $payload): ?Model
    {
        $payload['created_by'] = Auth::id();
        $model = $this->model->create($payload);

        return $model->fresh();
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

        return $model->update($payload);
    }

    /**
     * Delete model by id.
     *
     * @param int $modelId
     * @return bool
     */
    public function deleteById(int $modelId): bool
    {
        return $this->findById($modelId)->delete();
    }


    /**
     * Count results of repository
     *
     * @param array  $orwhere
     * @param array  $filter
     * @param string $columns
     *
     * @return int
     */
    public function count(array $orwhere = [], array $filter= [], $columns = '*')
    {

        $this->setFilter($filter);

        if (count($orwhere) > 0) {
            $this->applyConditionsOrWhere($orwhere);
        }

        $result = $this->model->count($columns);

        return $result;
    }

    /**
     * Find data by multiple fields
     *
     * @param array $where
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhere(array $where, $columns = ['*'])
    {

        $this->applyConditions($where);
        //var_dump($this->model->toSql());
        $model = $this->model->get($columns);

        return $this->parserResult($model);
    }

    /**
     * Find data by multiple fields
     *
     * @param array $where
     * @param array $columns
     *
     * @return mixed
     */
    public function findOrWhere(array $where, $columns = ['*'])
    {

        $this->applyConditionsOrWhere($where);
        //var_dump($this->model->toSql());
        $model = $this->model->get($columns);

        return $this->parserResult($model);
    }


    /**
     * Find data by field and value
     *
     * @param       $field
     * @param       $value
     * @param array $columns
     *
     * @return mixed
     */
    public function findByField($field, $value = null, $columns = ['*'])
    {
        $model = $this->model->where($field, '=', $value)->get($columns);
        return $this->parserResult($model);
    }

    /**
     * Find data by multiple values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereIn($field, array $values, $columns = ['*'])
    {
        $model = $this->model->whereIn($field, $values)->get($columns);
        return $this->parserResult($model);
    }

    /**
     * Find data by excluding multiple values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereNotIn($field, array $values, $columns = ['*'])
    {
        $model = $this->model->whereNotIn($field, $values)->get($columns);
        return $this->parserResult($model);
    }

    /**
     * Find data by between values in one field
     *
     * @param       $field
     * @param array $values
     * @param array $columns
     *
     * @return mixed
     */
    public function findWhereBetween($field, array $values, $columns = ['*'])
    {
        $model = $this->model->whereBetween($field, $values)->get($columns);
        return $this->parserResult($model);
    }

    /**
     * Applies the given where conditions to the model.
     *
     * @param array $orwhere
     *
     * @return void
     */
    protected function applyConditionsOrWhere(array $orwhere)
    {
        $this->model->getQuery()->wheres = [];
        $this->model->getQuery()->bindings['where'] = [];

//        $posts = $this->repository->findWhere([
//            //Default Condition =
//            'state_id'=>'10',
//            'country_id'=>'15',
//
//            //Custom Condition
//            ['columnName1','>','10'],
//
//            //DATE, DAY, MONTH, YEAR
//            ['columnName2','DATE','2021-07-02'], //whereDate
//            ['columnName3','DATE >=','2021-07-02'], //whereDate with operator
//
//            ['columnName4','IN',['value1','value2']], //whereIn
//            ['columnName5','NOTIN',['value1','value2']], //whereNotIn
//            ['columnName6','EXIST',''], //whereExists
//
//            //HAS, HASMORPH, DOESNTHAVE, DOESNTHAVEMORPH
//            ['columnName7','HAS',function($query){}], //whereHas
//
//            //BETWEEN, BETWEENCOLUMNS, NOTBETWEEN, NOTBETWEENCOLUMNS
//            ['columnName8','BETWEEN',[10, 100]], //whereBetween
//        ]);

        foreach ($orwhere as $field => $value) {
            if (is_array($value)) {
                list($field, $condition, $val) = $value;
                //smooth input
                $condition = preg_replace('/\s\s+/', ' ', trim($condition));

                //split to get operator, syntax: "DATE >", "DATE =", "DAY <"
                $operator = explode(' ', $condition);
                if (count($operator) > 1) {
                    $condition = $operator[0];
                    $operator = $operator[1];
                } else $operator = null;
                switch (strtoupper($condition)) {
                    case 'IN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereIn($field, $val);
                        break;
                    case 'NOTIN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereNotIn($field, $val);
                        break;
                    case 'DATE':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->orWhereDate($field, $operator, $val);
                        break;
                    case 'DAY':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->orWhereDay($field, $operator, $val);
                        break;
                    case 'MONTH':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->orWhereMonth($field, $operator, $val);
                        break;
                    case 'YEAR':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereYear($field, $operator, $val);
                        break;
                    case 'EXISTS':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->orWhereExists($val);
                        break;
                    case 'HAS':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->orWhereHas($field, $val);
                        break;
                    case 'HASMORPH':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->orWhereHasMorph($field, $val);
                        break;
                    case 'DOESNTHAVE':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->orWhereDoesntHave($field, $val);
                        break;
                    case 'DOESNTHAVEMORPH':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->orWhereDoesntHaveMorph($field, $val);
                        break;
                    case 'BETWEEN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereBetween($field, $val);
                        break;
                    case 'BETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereBetweenColumns($field, $val);
                        break;
                    case 'NOTBETWEEN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereNotBetween($field, $val);
                        break;
                    case 'NOTBETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->orWhereNotBetweenColumns($field, $val);
                        break;
                    case 'RAW':
                        $this->model = $this->model->orWhereRaw($val);
                        break;
                    case 'NULL':
                        $this->model = $this->model->whereNull($field);
                        //dd($this->model->getQuery()->wheres);
                        break;
                    default:
                        $this->model = $this->model->orWhere($field, $condition, $val);
                }
            } else {
                $this->model = $this->model->where(function($query)use($field , $value) {
                    $query->orWhere($field, '=', $value);
                });
            }
        }
    }


    /**
     * Applies the given where conditions to the model.
     *
     * @param array $where
     *
     * @return void
     */
    protected function applyConditions(array $where)
    {

        $this->model->getQuery()->wheres = [];
        $this->model->getQuery()->bindings['where'] = [];
        //dd($where);
        foreach ($where as $field => $value) {
            if (is_array($value)) {
                list($field, $condition, $val) = $value;
                //smooth input
                $condition = preg_replace('/\s\s+/', ' ', trim($condition));

                //split to get operator, syntax: "DATE >", "DATE =", "DAY <"
                $operator = explode(' ', $condition);
                if (count($operator) > 1) {
                    $condition = $operator[0];
                    $operator = $operator[1];
                } else $operator = null;
                switch (strtoupper($condition)) {
                    case 'IN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereIn($field, $val);
                        break;
                    case 'NOTIN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereNotIn($field, $val);
                        break;
                    case 'DATE':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereDate($field, $operator, $val);
                        break;
                    case 'DAY':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereDay($field, $operator, $val);
                        break;
                    case 'MONTH':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereMonth($field, $operator, $val);
                        break;
                    case 'YEAR':
                        if (!$operator) $operator = '=';
                        $this->model = $this->model->whereYear($field, $operator, $val);
                        break;
                    case 'EXISTS':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereExists($val);
                        break;
                    case 'HAS':
                        $this->model = $this->model->whereHas($field, $val);
                        break;
                    case 'HASMORPH':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereHasMorph($field, $val);
                        break;
                    case 'DOESNTHAVE':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereDoesntHave($field, $val);
                        break;
                    case 'DOESNTHAVEMORPH':
                        if (!($val instanceof Closure)) throw new RepositoryException("Input {$val} must be closure function");
                        $this->model = $this->model->whereDoesntHaveMorph($field, $val);
                        break;
                    case 'BETWEEN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereBetween($field, $val);
                        break;
                    case 'BETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereBetweenColumns($field, $val);
                        break;
                    case 'NOTBETWEEN':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereNotBetween($field, $val);
                        break;
                    case 'NOTBETWEENCOLUMNS':
                        if (!is_array($val)) throw new RepositoryException("Input {$val} mus be an array");
                        $this->model = $this->model->whereNotBetweenColumns($field, $val);
                        break;
                    case 'RAW':
                        //dd($val);
                        $this->model = $this->model->whereRaw($val);
                        break;
                    case 'NULL':
                        $this->model = $this->model->whereNull($field);
                        //dd($this->model->getQuery()->wheres);
                        break;
                    default:
                        $this->model = $this->model->where($field, $condition, $val);
                }
            } else {
                $this->model = $this->model->where($field, '=', $value);
            }
        }
        //dd($this->model->getQuery()->bindings['where']);
    }


    /**
     * Wrapper result data
     *
     * @param mixed $result
     *
     * @return mixed
     */
    public function parserResult($result)
    {
        return $result;
    }

    /**
     * @throws RepositoryException
     */
    public function resetModel()
    {
        $this->model = $this->model();
    }


}
