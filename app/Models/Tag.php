<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type', 'status','created_by', 'updated_by'
    ];

    /**
     * The product that belong to the user.
     */
    public function page()
    {
        return $this->belongsToMany(Page::class, 'pages_tag');
    }

    /**
     * The product that belong to the user.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tag');
    }

    public function detail()
    {
        return $this->hasMany(TagsDetail::class);
    }

    public function getTagByAlias($alias){

        $query = Tag::query();
        $query->select(
            'tags.*',
            'tags_detail.name as name',
            'tags_detail.description as description',
            'tags_detail.seo_description as seo_description',
            'tags_detail.seo_keywords as seo_keywords',
            'tags_detail.alias as alias')
            ->join('tags_detail', 'tags.id', '=', 'tags_detail.tag_id')
            ->where('tags.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('tags_detail.alias', '=', $alias)
            ->where('tags_detail.language_id', '=', getCurrentLangId());


        $tags = $query->first();
        return $tags;
    }
}
