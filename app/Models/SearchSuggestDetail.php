<?php

namespace App\Models;

//use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SearchSuggestDetail extends Model
{
    use HasFactory;
//    use Searchable;
    protected $table = 'search_suggest_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'search_suggest_id',
        'name',
        'value',
    ];

    public function searchSuggest()
    {
        return $this->belongsTo(SearchSuggest::class);
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array
     */
//    public function toSearchableArray()
//    {
//        //$array = $this->toArray();
//        return [
//            'id' => $this->id,
//            'name' => $this->name,
//       ];
//
//        //return $array;
//    }
}
