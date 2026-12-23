<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TagsDetail extends Model
{
    use HasFactory;
    protected $table = 'tags_detail';
    public $timestamps = false;

    protected $fillable = [
        'language_id',
        'tag_id',
        'name',
        'description',
        'seo_description',
        'seo_keywords',
        'alias',
        'short_description',
    ];

    public function tags()
    {
        return $this->belongsTo(Tag::class);
    }
}
