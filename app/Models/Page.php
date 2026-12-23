<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Page extends Model
{
    use HasFactory;
    protected $table = 'pages';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'status', 'expired_at', 'published_at', 'layout', 'position', 'created_by', 'updated_by', 'old_id', 'featured', 'type', 'logs'
    ];

    /**
     * The category that belong to the user.
     */
    public function option()
    {
        return $this->belongsToMany(Options::class, 'pages_option');
    }

    /**
     * The category that belong to the user.
     */
    public function category()
    {
        return $this->belongsToMany(Category::class, 'pages_category');
    }

    public function children()
    {
        return $this->belongsToMany(Page::class, 'page_child','id','pages_children_id');
    }

    public function tag()
    {
        return $this->belongsToMany(Tag::class, 'pages_tag');
    }

    public function detail()
    {
        return $this->hasMany(PagesDetail::class);
    }

    public function getDetailPageById($id, $lang) {
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail_product',
                'pages_detail.alias as alias',
                'pages_detail.sapo as sapo',
                'pages_detail.short_description as short_description',
                'pages_detail.data_layout as data_layout',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
                'categories_detail.image as image',
                'categories.type as type',
                'categories.parent_id as parent_id',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages.id', '=', (int)$id)
            ->where('pages_detail.language_id', '=', $lang)
            ;

        $can_preview = false;
        if(Auth::check()){
                $can_preview = true;
        }

        if(!$can_preview){
            $page = $page->where('pages.status', '=', EnumCommon::STATUS_ACTIVE);
            $page = $page->where('pages.published_at', '<', $now);
        }

        return $page->first();;
    }

    public function getPageById($id, $lang) {
        $can_preview = canPreviewPost();

        if(Auth::check()){

            // if(str_contains($role_name, 'super admin') || str_contains($role_name, 'moderator') || str_contains($role_name, 'approver') || str_contains($role_name, 'creator')){
            //     $can_preview = true;
            // }

        }

        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'layout.type as type_layout',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail_product',
                'pages_detail.alias as alias',
                'pages_detail.sapo as sapo',
                'pages_detail.short_description as short_description',
                'pages_detail.data_layout as data_layout',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
                'categories_detail.image as image_cate',
                'categories.type as type',
                'categories.parent_id as parent_id',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->join('layout', 'pages.layout', '=', 'layout.id')
            ->where('pages.id', '=', (int)$id)
            //->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            //->where('pages.published_at', '<', $now)
            ->where('pages_detail.language_id', '=', $lang);
            //->first();

        if(!$can_preview){
            $page = $page->where('pages.status', '=', EnumCommon::STATUS_ACTIVE);
            $page = $page->where('pages.published_at', '<', $now);
        }

        return $page->first();
    }

    public function getPageByOldId($oldId, $lang) {
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail_product',
                'pages_detail.alias as alias',
                'pages_detail.sapo as sapo',
                'pages_detail.short_description as short_description',
                'pages_detail.data_layout as data_layout',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
                'categories_detail.image as image',
                'categories.type as type',
                'categories.parent_id as parent_id',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages.old_id', '=', (int)$oldId)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('pages.published_at', '<', $now)
            ->where('pages_detail.language_id', '=', $lang)
            ->first();

        return $page;
    }

    public function getPageByIdNotCate($id, $lang) {
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'layout.type as type_layout',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'pages_detail.sapo as sapo'
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('layout', 'pages.layout', '=', 'layout.id')
            ->where('pages.id', '=', (int)$id)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('pages.published_at', '<', $now)
            ->where('pages_detail.language_id', '=', $lang)
            ->first();

        return $page;
    }

    public function getLayoutPage($layout, $lang){
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'layout.path'
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('layout', 'layout.id', '=', 'pages.layout')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('layout.type', '=', $layout)
            ->first();

        return $page;
    }

    public function getPageByCateId($cateId, $lang) {
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.alias as alias',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.sapo as sapo',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.id', '=', (int)$cateId)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('pages.published_at', '<', $now)
            ->where('pages_detail.language_id', '=', $lang)
            ->orderBy('pages.published_at', 'desc')
            ->first();

        return $page;
    }

    public function getHotNews($lang, $limit){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.id', '!=', 29)
            ->where('categories.id', '!=', 42)
            ->limit($limit)
            ->orderBy('pages.position', 'desc')
            ->orderBy('pages.published_at', 'desc')
            ->get()->toArray();

        return $page;
    }

    public function getNewsByCateActive($idActive = 0,$diadiem = 0 , $phongban = 0 , $cateId, $lang, $limit, $currentPage = 1, $featured = 0){

        $now = date('Y-m-d H:i:s');

        $query = Page::query();
        $query->select(
            'pages.*',
            'pages_detail.name as name',
            'pages_detail.description as description',
            'pages_detail.seo_title as seo_title',
            'pages_detail.seo_description as seo_description',
            'pages_detail.seo_keywords as seo_keywords',
            'pages_detail.image as image',
            'pages_detail.alias as alias')
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('pages_option', 'pages.id', '=', 'pages_option.page_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages_category.category_id', '=', $cateId)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE);

        if($idActive > 0)
            $query->where('pages.type', '=', $idActive);

        if($diadiem > 0)
            $query->whereIn('pages.id' , function($query) use($diadiem){
                $query->select('page_id')->from('pages_option')->where('options_id', '=' ,$diadiem);
            });

        if($phongban > 0)
            $query->whereIn('pages.id' , function($query) use($phongban){
            $query->select('page_id')->from('pages_option')->where('options_id', '=' ,$phongban);
        });

        if($featured > 0)
            $query->where('pages.featured', '=', 1);

        $page = $query
            ->groupBy('pages.id')
            ->orderBy('pages.published_at', 'desc')
            ->paginate($limit ,'*', 'page', $currentPage);

        return $page;
    }

    public function getArrayNewsByCate($cateId, $lang, $limit, $id = 0, $featured = 0){
        $now = date('Y-m-d H:i:s');
        $query = Page::query();
        $query->select(
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            )
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories.id', '=', $cateId)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc');
        if($featured > 0)
            $query->where('pages.featured', '=', 1);
        if($id > 0)
            $query->where('pages.id', '!=', $id);

        $page = $query
            ->get()->toArray();

        return $page;
    }

    public function getNewsByCate($cateId, $lang, $limit){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories.id', '=', $cateId)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.id', '!=', 29)
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc')
            ->get()->toArray();

        return $page;
    }

    public function getNewsByOptions($lang, $limit){
        $now = date('Y-m-d H:i:s');
        $query = Page::query();
        $query->select(
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
            )
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc');

        $page = $query
            ->get()->toArray();

        return $page;
    }

    public function getNewsByType($optionId, $lang, $limit, $featured = 0){

        $now = date('Y-m-d H:i:s');
        $query = Page::query();
        $query->select(
            'pages.*',
            'pages_detail.name as name',
            'pages_detail.description as description',
            'pages_detail.seo_title as seo_title',
            'pages_detail.seo_description as seo_description',
            'pages_detail.seo_keywords as seo_keywords',
            'pages_detail.image as image',
            'pages_detail.alias as alias',
            'options.id as options_id',
            'options_detail.name as options_name',
            )
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_option', 'pages.id', '=', 'pages_option.page_id')
            ->join('options', 'options.id', '=', 'pages_option.options_id')
            ->join('options_detail', 'options.id', '=', 'options_detail.options_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages.type', '=', $optionId)
            ->where('options_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->limit($limit)
            ->groupBy('pages.id')
            ->orderBy('pages.published_at', 'desc');

        if($featured > 0)
            $query->where('pages.featured', '=', 1);

        $page = $query
            ->get()->toArray();

        return $page;
    }

    public function getNewsByOption($optionId, $lang, $limit){

        $now = date('Y-m-d H:i:s');
        $query = Page::query();
        $query->select(
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'options.id as options_id',
                'options_detail.name as options_name'
            )
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_option', 'pages.id', '=', 'pages_option.page_id')
            ->join('options', 'options.id', '=', 'pages_option.options_id')
            ->join('options_detail', 'options.id', '=', 'options_detail.options_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('options.id', '=', $optionId)
            ->where('options_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc');

        $page = $query
            ->get()->toArray();

        return $page;
    }

    public function getAllNewsByCatePaging($arrCateId, $lang, $pageSize, $featured = 0){
        $now = date('Y-m-d H:i:s');

        if($featured == 0){
            $blog = $this->paginateArray(
                DB::table('pages')
                    ->select([
                        'pages.*',
                        'pages_detail.name as name',
                        'pages_detail.sub_title as sub_title',
                        'pages_detail.description as description',
                        'pages_detail.seo_title as seo_title',
                        'pages_detail.seo_description as seo_description',
                        'pages_detail.thumbnail_product as thumbnail_product',
                        'pages_detail.seo_keywords as seo_keywords',
                        'pages_detail.image as image',
                        'pages_detail.alias as alias',
                        'categories.id as cate_id',
                        'categories_detail.name as cate_name',
                        'categories_detail.alias as cate_alias',
                    ])
                    ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
                    ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
                    ->join('categories', 'categories.id', '=', 'pages_category.category_id')
                    ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
                    ->where('pages_detail.language_id', '=', $lang)
                    ->where('categories_detail.language_id', '=', $lang)
                    ->whereIn('categories.id',  $arrCateId)
                    ->where('pages.published_at', '<', $now)
                    ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
                    ->orderBy('pages.position', 'desc')
                    ->orderBy('pages.published_at', 'desc')
                    ->get()->toArray()
                ,
                $pageSize
            )->appends(request()->query());
        }else{
            $blog = $this->paginateArray(
                DB::table('pages')
                    ->select([
                        'pages.*',
                        'pages_detail.name as name',
                        'pages_detail.sub_title as sub_title',
                        'pages_detail.description as description',
                        'pages_detail.seo_title as seo_title',
                        'pages_detail.seo_description as seo_description',
                        'pages_detail.thumbnail_product as thumbnail_product',
                        'pages_detail.seo_keywords as seo_keywords',
                        'pages_detail.image as image',
                        'pages_detail.alias as alias',
                        'categories.id as cate_id',
                        'categories_detail.name as cate_name',
                        'categories_detail.alias as cate_alias',
                    ])
                    ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
                    ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
                    ->join('categories', 'categories.id', '=', 'pages_category.category_id')
                    ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
                    ->where('pages_detail.language_id', '=', $lang)
                    ->where('categories_detail.language_id', '=', $lang)
                    ->whereIn('categories.id',  $arrCateId)
                    ->where('pages.published_at', '<', $now)
                    ->where('pages.featured', '!=', $featured)
                    ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
                    ->orderBy('pages.published_at', 'desc')
                    ->get()->toArray()
                ,
                $pageSize
            )->appends(request()->query());
        }


        return $blog;
    }

    public function getAllProductByCate($arrCateId, $lang){
        $now = date('Y-m-d H:i:s');
        $product = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.short_description as short_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories.parent_id as parent_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->whereIn('categories.id',  $arrCateId)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->orderBy('pages.id', 'asc')
            ->get()->toArray();

        return $product;
    }

    public function getHotNewsByCate($arrCateId, $lang, $limit){
        $now = date('Y-m-d H:i:s');
        $hotNews = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.short_description as short_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories.parent_id as parent_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->whereIn('categories.id',  $arrCateId)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->orderBy('pages.published_at', 'desc')
            ->limit($limit)
            ->get()->toArray();

        return $hotNews;
    }

    public function getRelatedPage($arrTag, $currentPageId, $cateId ,$lang, $limit = 0){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.short_description as short_description',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias'
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->join('pages_tag', 'pages.id', '=', 'pages_tag.page_id')
            ->join('tags', 'tags.id', '=', 'pages_tag.tag_id')
            ->join('tags_detail', 'tags.id', '=', 'tags_detail.tag_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages.id', '!=', $currentPageId)
            ->where('categories.id', '=', $cateId)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->whereIn('tags.id', $arrTag)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->groupBy('pages.id')
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc')
            ->get()->toArray();

        return $page;
    }

    public function getProductHomePage($lang, $limit){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.short_description as short_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories.parent_id as parent_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_PRODUCT)
            ->where('pages.position', '=', EnumCommon::POSITION_PAGE_HOME)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->limit($limit)
            ->orderBy('pages.published_at', 'desc')
            ->get()->toArray();

        return $page;
    }

    public function getProducts($lang, $current = 0){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_PRODUCT)
            ->where('pages.published_at', '<', $now)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE);
            if ($current !== 0){
                $page->where('pages.id', '!=', $current);
            }

        return $page->get()->toArray();
    }

    public function getChild($productId, $lang){
        $now = date('Y-m-d H:i:s');
        $page = DB::table('pages')
            ->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.short_description as short_description',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories.parent_id as parent_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias'
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_PRODUCT)
            ->whereIn('pages.id', PagesChildren::select(['pages_children_id'])
                ->where('id', $productId)
            )
            ->where('categories_detail.language_id', '=', $lang)
            ->where('pages.published_at', '<', $now)
            ->get()->toArray();

        return $page;
    }

    public function getBaoCaoTaiChinh($lang, $cateId, $year = 0){
        $query = Page::query();
        $query->select([
                'pages.*',
                'pages_detail.name as name',
                'pages_detail.sub_title as sub_title',
                'pages_detail.description as description',
                'pages_detail.seo_title as seo_title',
                'pages_detail.seo_description as seo_description',
                'pages_detail.short_description as short_description',
                'pages_detail.seo_keywords as seo_keywords',
                'pages_detail.image as image',
                'pages_detail.thumbnail_product as thumbnail',
                'pages_detail.alias as alias',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
                'categories_detail.alias as cate_alias',
            ])
            ->join('pages_detail', 'pages.id', '=', 'pages_detail.page_id')
            ->join('pages_category', 'pages.id', '=', 'pages_category.page_id')
            ->join('categories', 'categories.id', '=', 'pages_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('pages_detail.language_id', '=', $lang)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.id', '=', $cateId)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_REPORT)
            ->where('pages.status', '=', EnumCommon::STATUS_ACTIVE);

        if ($year !== 0){
            $query->whereYear('pages.published_at', '=', $year);
        }

        $query->orderBy('pages.published_at', 'desc')
            ->get()->toArray();

        $page = $query
            ->get()->toArray();

        return $page;
    }

    public function paginateArray($data, $perPage = 15)
    {
        $page = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $total = count($data);
        $results = array_slice($data, ($page - 1) * $perPage, $perPage);

        return new LengthAwarePaginator($results, $total, $perPage, $page, [
            'path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(),
        ]);
    }
}
