<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Laravel\Scout\Searchable;

class PagesDetail extends Model
{
    use HasFactory;
//    use Searchable;

    protected $table = 'pages_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'page_id',
        'name',
        'sub_title',
        'image',
        'thumbnail_product',
        'description',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'sapo',
        'alias',
        'short_description',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

     /**
     * Get the indexable data array for the model.
     *
     * @return array
     */
//    public function toSearchableArray()
//    {
//        $array = $this->toArray();
//
//        return [
//            'id' => $this->id,
//            'name' => $this->name,
//            'description' => $this->description
//       ];
//
//        //return $array;
//    }
}
