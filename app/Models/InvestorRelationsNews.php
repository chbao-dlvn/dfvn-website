<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class InvestorRelationsNews extends Model
{
    use HasFactory;

    protected $table = 'dfvn_news';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'status', 'sticky', 'highlights', 'published_at', 'created_by', 'updated_by', 'logs'
    ];

    /**
     * The category that belong to the user.
     */
    public function category()
    {
        return $this->belongsToMany(Category::class, 'dfvn_news_category','dfvn_news_id');
    }

    public function detail()
    {
        return $this->hasMany(InvestorRelationsNewsDetail::class,'dfvn_news_id');
    }

    public function getStickyNews($lang, $sticky){
        
        $data = DB::table('dfvn_news')
        ->select([
            'dfvn_news.*',
            'dfvn_news_detail.name as name',
            'dfvn_news_detail.summary as summary',
            'dfvn_news_detail.description as description',
            'dfvn_news_detail.image as image',
            'categories.id as cate_id',
            'categories_detail.name as cate_name',
            'categories_detail.alias as cate_alias',
        ])
        ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
        ->join('dfvn_news_category', 'dfvn_news.id', '=', 'dfvn_news_category.dfvn_news_id')
        ->join('categories', 'categories.id', '=', 'dfvn_news_category.category_id')
        ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
        ->where('dfvn_news.sticky', '=', $sticky)
        ->where('dfvn_news_detail.language_id', '=', $lang)
        ->where('categories_detail.language_id', '=', $lang)
        ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
        ->where('dfvn_news.status', '=', EnumCommon::STATUS_ACTIVE)
        ->orderBy('dfvn_news.created_at', 'desc')
        ->get()->first();

        return $data;
    }

    public function getHighlightsNews($lang, $sticky, $highlights, $limit){

        $data = DB::table('dfvn_news')
        ->select([
            'dfvn_news.*',
            'dfvn_news_detail.name as name',
            'dfvn_news_detail.summary as summary',
            'dfvn_news_detail.description as description',
            'dfvn_news_detail.image as image',
            'categories.id as cate_id',
            'categories_detail.name as cate_name',
            'categories_detail.alias as cate_alias',
        ])
        ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
        ->join('dfvn_news_category', 'dfvn_news.id', '=', 'dfvn_news_category.dfvn_news_id')
        ->join('categories', 'categories.id', '=', 'dfvn_news_category.category_id')
        ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
        ->where('dfvn_news.sticky', '=', $sticky)
        ->where('dfvn_news.highlights', '=', $highlights)
        ->where('dfvn_news_detail.language_id', '=', $lang)
        ->where('categories_detail.language_id', '=', $lang)
        ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
        ->where('dfvn_news.status', '=', EnumCommon::STATUS_ACTIVE)
        ->orderBy('dfvn_news.created_at', 'desc')
        ->limit($limit)
        ->get()->toArray();

        return $data;
    }

    

    public function getNews($lang, $limit = 0){

        $query = DB::table('dfvn_news')
        ->select([
            'dfvn_news.*',
            'dfvn_news_detail.name as name',
            'dfvn_news_detail.summary as summary',
            'dfvn_news_detail.description as description',
            'dfvn_news_detail.image as image',
            'categories.id as cate_id',
            'categories_detail.name as cate_name',
            'categories_detail.alias as cate_alias',
        ])
        ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
        ->join('dfvn_news_category', 'dfvn_news.id', '=', 'dfvn_news_category.dfvn_news_id')
        ->join('categories', 'categories.id', '=', 'dfvn_news_category.category_id')
        ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
        ->where('dfvn_news_detail.language_id', '=', $lang)
        ->where('categories_detail.language_id', '=', $lang)
        ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
        ->where('dfvn_news.status', '=', EnumCommon::STATUS_ACTIVE)
        ->orderBy('dfvn_news.published_at', 'desc');

        if ($limit > 0) {
            $query->limit($limit);
        }
        $data = $query->get();

        return $data;
    }

    public function getRelatedNews($lang){

        $query = DB::table('dfvn_news')
        ->select([
            'dfvn_news.*',
            'dfvn_news_detail.name as name',
            'dfvn_news_detail.summary as summary',
            'dfvn_news_detail.description as description',
            'dfvn_news_detail.image as image',
            'categories.id as cate_id',
            'categories_detail.name as cate_name',
            'categories_detail.alias as cate_alias',
        ])
        ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
        ->join('dfvn_news_category', 'dfvn_news.id', '=', 'dfvn_news_category.dfvn_news_id')
        ->join('categories', 'categories.id', '=', 'dfvn_news_category.category_id')
        ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
        ->where('dfvn_news_detail.language_id', '=', $lang)
        ->where('categories_detail.language_id', '=', $lang)
        ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
        ->where('dfvn_news.status', '=', EnumCommon::STATUS_ACTIVE)
        ->orderBy('dfvn_news.published_at', 'desc');

        return $query;
    }

    public function getNewsById($lang, $id){

        $data = DB::table('dfvn_news')
        ->select([
            'dfvn_news.*',
            'dfvn_news_detail.name as name',
            'dfvn_news_detail.summary as summary',
            'dfvn_news_detail.description as description',
            'dfvn_news_detail.image as image',
            'categories.id as cate_id',
            'categories_detail.name as cate_name',
            'categories_detail.alias as cate_alias',
        ])
        ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
        ->join('dfvn_news_category', 'dfvn_news.id', '=', 'dfvn_news_category.dfvn_news_id')
        ->join('categories', 'categories.id', '=', 'dfvn_news_category.category_id')
        ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
        ->where('dfvn_news.id', '=', $id)
        ->where('dfvn_news_detail.language_id', '=', $lang)
        ->where('categories_detail.language_id', '=', $lang)
        ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
        ->where('dfvn_news.status', '=', EnumCommon::STATUS_ACTIVE)
        ->get()->first();

        return $data;
    }
}
