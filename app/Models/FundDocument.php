<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FundDocument extends Model
{
    use HasFactory;
    protected $table = 'dfvn_fund_document';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'nid',
        'uuid',
        'vid',
        'uid',
        'author_name',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'sticky',
        'promote',
        'langcode',
        'status',
        'document_date',
        'document_year',
        'document_uri',
        'search_uri',
        'path_pid',
        'path_source',
        'logs'
    ];

    public function detail()
    {
        return $this->hasMany(FundDocumentDetail::class, 'fund_document_id');
    }

    /**
     * The category that belong to the user.
     */
    public function category()
    {
        return $this->belongsToMany(Category::class, 'dfvn_fund_document_category', 'fund_document_id');
    }

    public function getFundDocumentByID($id) {

        $data = DB::table('dfvn_fund_document')
            ->select([
                'dfvn_fund_document.*'
            ])
            ->where('dfvn_fund_document.id', '=', $id)
            ->first();

        return $data;
    }

    public function getFundDocumentListByCategoryId($lang = 'vi', $paginate = 6, $search = '', $cate = 'All', $year = 'All')
    {
        $query = DB::table('dfvn_fund_document')
            ->select([
                'dfvn_fund_document.*'
            ])
            ->where('dfvn_fund_document.langcode', '=', $lang)
            ->where('dfvn_fund_document.deleted', 0)
            ->where('dfvn_fund_document.status', 1);

        if (!empty($search)) {
            $query = $query->where('dfvn_fund_document.title', 'like', "%$search%");
        }

        if (!empty($cate) && $cate != 'All') {
            $query = $query->where('dfvn_fund_document.field_fund_document_category_id', '=', $cate);
        }

        if (!empty($year) && $year != 'All') {
            $query = $query->where('dfvn_fund_document.field_fund_document_year', $year);
        }

        $query = $query->orderByDesc('dfvn_fund_document.field_fund_document_published_date')->paginate($paginate);

        return $query;
    }

    public function getCateId($categoryKeyName, $lang){
        $category = Category::where('categories.status', EnumCommon::STATUS_ACTIVE)
        ->where('categories.type', EnumCommon::TYPE_CATEGORY_FUND_DOCUMENT)
        ->join('categories_detail', 'categories_detail.category_id', '=', 'categories.id')
        ->where('categories_detail.language_id', $lang->id)
        ->where('categories_detail.name', 'like', "%$categoryKeyName%")
        ->pluck('categories_detail.name', 'categories.id');

        $cateId = array_key_first($category->toArray());

        return $cateId;
    }

    public function getFundDocumentsByCate($current_language = 'vi', $paginate = 6, $search = '', $categoryKeyName, $year = 'All')
    {
        $now = date('Y-m-d H:i:s');
        $lang = DB::table('language')->where('code', $current_language)->first();

        $cateId = $this->getCateId($categoryKeyName, $lang);

        $query = DB::table('dfvn_fund_document')
            ->select([
                'dfvn_fund_document.*',
                'dfvn_fund_document_detail.name as name',
                'dfvn_fund_document_detail.document_uri as document_uri',
                'categories.id as cate_id',
                'categories_detail.name as cate_name',
            ])
            ->join('dfvn_fund_document_detail', 'dfvn_fund_document.id', '=', 'dfvn_fund_document_detail.fund_document_id')
            ->join('dfvn_fund_document_category', 'dfvn_fund_document.id', '=', 'dfvn_fund_document_category.fund_document_id')
            ->join('categories', 'categories.id', '=', 'dfvn_fund_document_category.category_id')
            ->join('categories_detail', 'categories.id', '=', 'categories_detail.category_id')
            ->where('dfvn_fund_document_detail.language_id', '=', $lang->id)
            ->where('categories.id', '=', $cateId)
            ->where('categories_detail.language_id', '=', $lang->id)
            ->where('dfvn_fund_document.document_date', '<', $now)
            ->where('dfvn_fund_document.status', '=', EnumCommon::STATUS_ACTIVE);

        if (!empty($search)) {
            $query->where('dfvn_fund_document_detail.name', 'like', "%$search%");
        }

        if (!empty($year) && $year != 'All') {
            $query->where('dfvn_fund_document.document_year', $year);
        }

        return $query->orderByDesc('dfvn_fund_document.document_date')->paginate($paginate);
    }
}
