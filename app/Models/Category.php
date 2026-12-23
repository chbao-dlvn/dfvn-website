<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Category extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'categories';
    protected $fillable = [
        'status', 'parent_id', 'type', 'layout', 'sort', 'position', 'created_by', 'updated_by', 'old_id'
    ];

    public function setParentIdAttribute($value)
    {
        $this->attributes['parent_id'] = $value ??  EnumCommon::STATUS_INACTIVE;
    }

    /**
     * The product that belong to the user.
     */
    public function product()
    {
        return $this->belongsToMany(Product::class, 'product_category');
    }

    /**
     * The product that belong to the user.
     */
    public function page()
    {
        return $this->belongsToMany(Product::class, 'pages_category');
    }

    /**
     * The product that belong to the user.
     */
    public function fundDocument()
    {
        return $this->belongsToMany(FundDocument::class, 'dfvn_fund_document_category');
    }

    public function detail()
    {
        return $this->hasMany(CategoryDetail::class);
    }

    public function getCategoryBySlug($slug, $lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_title as seo_title',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_NEWS)
            ->where('categories_detail.alias', '=', $slug)
            ->where('categories_detail.language_id', '=', $lang)
            ->first();

        return $cate;
    }

    public function getCategoryById($id, $lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_title as seo_title',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords',
                'categories_detail.data_layout as data_layout'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.id', '=', $id)
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories_detail.language_id', '=', $lang)
            ->first();

        return $cate;
    }

    public function getCategoryByOldId($oldId, $lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_title as seo_title',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords',
                'categories_detail.data_layout as data_layout'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.old_id', '=', $oldId)
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories_detail.language_id', '=', $lang)
            ->first();

        return $cate;
    }

    public function getCategoryQuy($lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords',
                'categories_detail.short_description as short_description',
                'categories_detail.data_layout as data_layout'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_QUY)
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories_detail.language_id', '=', $lang)
            ->orderBy('categories.sort', 'asc')
            ->get()->toArray();

        return $cate;
    }

    public function getCategoryParent($cateId, $lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords',
                'categories_detail.data_layout as data_layout'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.id', '=', $cateId)
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories_detail.language_id', '=', $lang)
            ->first();

        return $cate;
    }

    public function getListCateChild($cateId, $lang, $type = EnumCommon::TYPE_CATEGORY_NEWS, $limit = 0) {

        $query = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', $type)
//            ->where('categories.position', '=', EnumCommon::POSITION_CATEGORY_IN_OVERVIEW)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.parent_id', '=', $cateId)
            ->orderBy('categories.sort', 'asc');
        if ($limit > 0){
            $query->limit($limit);
        }
        $query->get();

        return $query->get();
    }

    public function getListCateChildInOverView($cateId, $lang, $type = EnumCommon::TYPE_CATEGORY_NEWS, $limit = 0) {

        $query = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', $type)
            ->where('categories.position', '=', EnumCommon::POSITION_CATEGORY_IN_OVERVIEW)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.parent_id', '=', $cateId)
            ->orderBy('categories.position', 'asc');
        if ($limit > 0){
            $query->limit($limit);
        }
        $query->get();

        return $query->get();
    }

    public function getListCateChild2($cateId, $lang, $type = EnumCommon::TYPE_CATEGORY_NEWS, $limit = 0) {

        $query = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', $type)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('categories.parent_id', '=', $cateId)
            ->orderBy('categories.sort', 'asc');
        if ($limit > 0){
            $query->limit($limit);
        }
        $query->get();

        return $query->get();
    }

    public function getCategoryProductParent( $lang) {

        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories.type', '=', EnumCommon::TYPE_CATEGORY_PRODUCT)
            ->where('categories.parent_id', '=', 0)
            ->where('categories_detail.language_id', '=', $lang)
            ->first();

        return $cate;
    }

    public function getCateByLayout($layout, $lang){
        $cate = DB::table('categories')
            ->select([
                'categories.*',
                'categories_detail.name as name',
                'categories_detail.image as image',
                'categories_detail.seo_description as seo_description',
                'categories_detail.alias as alias',
                'categories_detail.seo_keywords as seo_keywords'
            ])
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->join('layout', 'layout.id', '=', 'categories.layout')
            ->where('categories.status', '=', EnumCommon::STATUS_ACTIVE)
            ->where('categories_detail.language_id', '=', $lang)
            ->where('layout.type', '=', $layout)
            ->first();

        return $cate;
    }
}
