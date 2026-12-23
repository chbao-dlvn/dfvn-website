<?php

namespace App\Models;

use App\Enums\EnumCommon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FundReports extends Model
{
    use HasFactory;
    protected $table = 'dfvn_fund_reports';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $fillable = [
        'status', 'created_by', 'updated_by', 'report_category_id', 'published_at', 'year', 'logs'
    ];

    /**
     * The category that belong to the user.
     */
    public function category()
    {
        return $this->belongsToMany(Category::class, 'dfvn_fund_reports_category','dfvn_fund_reports_id');
    }

    public function detail()
    {
        return $this->hasMany(FundReportsDetail::class,'dfvn_fund_reports_id');
    }

    public function getFundReportsList($fund = '',$lang = '1', $paginate = 6, $search = '', $cate = 'All', $year = 'All')
    {
        if ($fund == 'dfvn-caf'){
            $catedetail = CategoryDetail::where(['name' => 'CAF Fund Reports'])->get()->first();
        }elseif ($fund == 'dfvn-fix'){
            $catedetail = CategoryDetail::where(['name' => 'FIX Fund Reports'])->get()->first();
        }elseif ($fund == 'dfvn-emf'){
            $catedetail = CategoryDetail::where(['name' => 'EMF Fund Reports'])->get()->first();
        }

        $query = DB::table('dfvn_fund_reports')
            ->select([
                'dfvn_fund_reports.*',
                'dfvn_fund_reports_detail.name',
                'dfvn_fund_reports_detail.file',
                'dfvn_fund_reports_detail.language_id',
            ])
            ->join('dfvn_fund_reports_detail', 'dfvn_fund_reports.id', '=', 'dfvn_fund_reports_detail.dfvn_fund_reports_id')
            ->join('dfvn_fund_reports_category', 'dfvn_fund_reports.id', '=', 'dfvn_fund_reports_category.dfvn_fund_reports_id')
            ->where('dfvn_fund_reports.status', '=', '1')
            ->where('dfvn_fund_reports_detail.language_id', '=', $lang)
            ->where('dfvn_fund_reports_category.category_id', '=', $catedetail->category_id);

        if (!empty($search)) {
            $query = $query->where('dfvn_fund_reports_detail.name', 'like', "%$search%");
        }

        if (!empty($cate) && $cate != 'All') {
            $query = $query->where('dfvn_fund_reports.report_category_id', '=', $cate);
        }

        if (!empty($year) && $year != 'All') {
            $query = $query->where('dfvn_fund_reports.year', '=', $year);
        }

        $query = $query->orderByDesc('dfvn_fund_reports.published_at')->paginate($paginate);
        return $query;
    }
}
