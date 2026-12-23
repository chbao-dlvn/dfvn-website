<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryDetail extends Model
{
    use HasFactory;
    protected $table = 'categories_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'category_id',
        'name',
        'image',
        'description',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'alias',
        'short_description',
        'data_layout',
    ];

    public function categories()
    {
        return $this->belongsTo(Category::class);
    }
}
