<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Setting;
use App\Models\FundReports;

class FundReportsController extends Controller
{
    public function index($lang, $fund, Request $request)
    {
        $langId = getCurrentLangId();
        $current_language = App::getLocale();
        $queryParrams = $request->all();
        $layout ='';

        if ($fund == 'dfvn-caf'){
            $layout = EnumCommon::TYPE_LAYOUT_FUND_REPORT_CAF;
        }elseif ($fund == 'dfvn-fix'){
            $layout = EnumCommon::TYPE_LAYOUT_FUND_REPORT_FIX;
        }elseif ($fund == 'dfvn-emf'){
            $layout = EnumCommon::TYPE_LAYOUT_FUND_REPORT_EMF;
        }

        $mPage = new Page();
        $page = $mPage->getLayoutPage($layout, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $search = '';
        $cate = 'All';
        $year = 'All';

        if (!empty($queryParrams['search'])) {
            $search = $queryParrams['search'];
        }

        if (!empty($queryParrams['cate'])) {
            $cate = $queryParrams['cate'];
        }

        if (!empty($queryParrams['year'])) {
            $year = $queryParrams['year'];
        }

        $mReports = new FundReports();
        $data = $mReports->getFundReportsList($fund, $langId, $paginate = 6, $search, $cate, $year);

        if(!empty($lang) )
        {
            $lang = '/' . $lang;
        }
        $function ='fund-reports';
        
        return view('frontend.home.fund-reports', [
            'page' => $page,
            'lang' => $lang,
            'function' => $function,
            'fund' => $fund,
            'data' => $data,
            'search' => $search,
            'cate' => $cate,
            'year' => $year,
            'classPage' => '', 
        ]);
    } 
}
