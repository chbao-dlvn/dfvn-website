<?php

namespace App\Http\Controllers\Backend;

use App\Enums\Customer\StatusEnum;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\CategoryPage;
use App\Models\Language;
use App\Models\Layout;
use App\Models\Page;
use Illuminate\Http\Request;
use DataTables;
use Auth;
use App\Repository\PagesRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class PageController extends Controller
{

    private $pagesRepository;
    private $langIdDefault;
    private $lang;

    public $category = [];
    public $tag = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct(PagesRepositoryInterface $pagesRepository)
    {
        $this->middleware('permission:pages-list|pages-create|pages-edit|pages-delete', [
            'only' => [
                'index',
                'show',
            ],
        ]);
        $this->middleware('permission:pages-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pages-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:pages-publisher', ['only' => ['destroy']]);
        $this->pagesRepository = $pagesRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $this->category = getCate(EnumCommon::TYPE_CATEGORY_PAGES);
        $this->tag  = getTag(EnumCommon::TYPE_TAG_PAGES, $this->langIdDefault);

        View::share('routePage', 'pages');
        View::share('titlePrefix', 'Trang Tĩnh');
        View::share('descriptionPage', 'Trang Tĩnh');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $title= "Quản lý";

        if($request->get('reset') == 1)
            $request->session()->put('filter', json_encode([], true));
        $tmp= json_decode($request->session()->get('filter'), true);

        $data = [];
        if(is_array($tmp)){
            foreach ($tmp as $val){
                foreach ($val as $k => $v){
                    $data[$k] = $v;
                }
            }
        }
        $user = Auth::user();

        $config = [
            'config' => [
                [
                    "label" => "ID",
                    "data"  => "id",
                    "name"  => "id",
                ],
                [
                    "label" => "Tên",
                    "data"  => "name",
                    "name"  => "name",
                ],
                [
                    "label" => "Url",
                    "data"  => "url",
                    "name"  => "url",
                    "btnTxt" => 'Link',
                    "renderHtml" => 'link',
                ],
                /*
                [
                    "label"      => "Loại Trang",
                    "data"       => "layout",
                    "name"       => "layout",
//                    "filter" => [
//                        'label' => "Loại trang",
//                        "type" => "select",
//                        'data' => config('global.type_layout'),
//                        'value' => isset($data["layout"]) ? $data["layout"] : 0
//                    ],
                ],
                */
                [
                    "label"      => "Danh mục",
                    "data"       => "category",
                    "name"       => "category",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Danh mục",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $this->category,
                        'value' => isset($data["category"]) ? $data["category"] : 0
                    ],
                ],
                /*
                [
                    "label"      => "Thẻ",
                    "data"       => "tag",
                    "name"       => "tag",
                    "renderHtml" => 'badge',
                    "filter" => [
                        'label' => "Thẻ",
                        "type" => "select",
                        //"class" => "multiple-remove",
                        //"multiple" => "multiple="multiple",
                        'data' => $this->tag,
                        'value' => isset($data["tag"]) ? $data["tag"] : 0
                    ],
                ],
                */
                [
                    "label"      => "Hình ảnh",
                    "data"       => "image",
                    "name"       => "image",
                    "renderHtml" => 'image',
                ],
                [
                    "label"      => "Trạng thái",
                    "data"       => "status",
                    "name"       => "status",
                    "renderHtml" => $user->can('pages-publisher') ?  'switch' : 'badge',
                ],
                [
                    "label"      => "Hành động",
                    "data"       => "action",
                    "name"       => "action",
                    "orderable"  => false,
                    "searchable" => false,
                ],
            ],

            'order' => [0, 'desc'],
            'url' => route('admin.pages.show', ['index']),
        ];
        $configJson = json_encode($config, true);

        return view('backend.partials.page.index', compact('title','configJson', 'config'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $action = 'store';
        $title= "Thêm mới";
        $category = $this->category;
        $tag = $this->tag;

        $language = DB::table('language')->get(['code','name'])->toArray();

        $layout = [];
        $listLayout = Layout::all();
        if(!$listLayout->isEmpty()) {
            foreach($listLayout as $c) {
                $layout[$c->id] = $c->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title','action','category', 'layout', 'tag', 'language'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate([
            'name_lang_vi' => 'required'
        ]);
        DB::beginTransaction();
        try {

            $data = $request->all();

            if ($data['name_lang_en'] == null){
                $data['name_lang_en'] = $data['name_lang_vi']. ' - English';
            }

            $data['alias_lang_en'] = formatUrl($data['name_lang_en']);
            $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

            $user = Auth::user();
            if(!$user->can('pages-publisher'))
                $data['status'] = 0;

            $pages = $this->pagesRepository->create($data);

            if (isset($data['category']) && !empty($data['category']))
                $pages->category()->sync($data['category']);

            if (isset($data['tag']) && !empty($data['tag']))
                $pages->tag()->sync($data['tag']);

            $dataDetail = getDetail($data, 1);

            if($dataDetail){
                foreach ($dataDetail as $k => $detail){
                    $dataLayout = [];
                    // get data layout
                    foreach ($detail as $kl => $vl){
                        if (strpos($kl,'layout_') !== false){
                            $dataLayout[$kl] = $vl;
                            unset($detail[$kl]);
                        }
                    }
                    $detail['data_layout'] = json_encode($dataLayout, true);

                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $detail['language_id'] = $language->id;
                    $pages->detail()->create($detail);
                }
            }

            DB::commit();

        } catch (\Throwable $e) {

            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            DB::rollBack();
            return redirect()->route('admin.pages.create')
                ->with('error', $messaggio)->withInput();
        }
        forgetCached('tuyendung_landing_page');
        return redirect()->route('admin.pages.index')->with('success', 'pages created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if ($request->ajax()) {

            $pageSize = ($request->length) ? $request->length : config('global.length');
            $start = ($request->start) ? $request->start : 0;
            $data = $this->pagesRepository->paginate($start, $pageSize, [['category','HAS',function($query){
                $query->where('type', EnumCommon::TYPE_CATEGORY_PAGES);
            }]]);
            $count_total = $this->pagesRepository->count([], []);

            $query = Page::query();
            $query->whereHas('category', function($query){
                $query->where('type', EnumCommon::TYPE_CATEGORY_PAGES);
            });
            $this->_filter($request['searchBy'], $request['search']['value'], $query);

            $request->session()->put('filter', json_encode($request['searchBy'], true));
            $countFilter = $query->count();

            return Datatables::of($data)->addIndexColumn()->addColumn('token', function ($row) {
                return csrf_token();
            })->filter(function ($query) use($request) {

                $this->_filter($request['searchBy'], $request['search']['value'], $query);

            })->addColumn('status', function ($row) {

                $user = Auth::user();
                if(!$user->can('pages-publisher')){
                    if($row->status == 0 ){
                        $temps[] = [
                            'data' => 'Off',
                            'class' =>  'bg-secondary',
                        ];
                    }else{
                        $temps[] = [
                            'data' => 'On',
                            'class' =>  'bg-success' ,
                        ];
                    }

                    return $temps;
                }
                return $row->status;
            })->addColumn('name', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->name : '';
            })->addColumn('url', function ($row) {


                $layoutDetail = DB::table('layout')->where('id', '=', $row->layout)->first();
                $route = [];
                //URL::forceRootUrl(env('APP_URL'));

                switch ($layoutDetail->type){
                    case EnumCommon::TYPE_LAYOUT_ABOUT_US:
                        $route[] = route('frontend.aboutUsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE:
                        $route[] = route('frontend.aboutUsMoreLang', ['lang' => $this->lang->code, 'name' => 'dai-ichi-life']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE_INSURANCE_COMPANY_OF_VIET_NAM:
                        $route[] = route('frontend.aboutUsMoreLang', ['lang' => $this->lang->code, 'name' => 'dai-ichi-life-insurance-company-of-viet-nam']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE_VIET_NAM_FUND_MANAGEMENT_COMPANY:
                        $route[] = route('frontend.aboutUsMoreLang', ['lang' => $this->lang->code, 'name' => 'dai-ichi-life-viet-nam-fund-management-company']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_OUR_VALUE:
                        $route[] = route('frontend.ourValueLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_OUR_PEOPLE_AND_LEADERSHIP:
                        $route[] = route('frontend.ourPeopleAndLeadershipLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_EXECUTIVE_OFFICERS:
                        $route[] = route('frontend.executiveOfficersLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_CAREERS:
                        $route[] = route('frontend.careersLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_CAREERS_PERSONAL_DEVELOPMENT:
                        $route[] = route('frontend.personalDevelopmentLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_CAREERS_TEAMWORK:
                        $route[] = route('frontend.teamworkLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_CAREERS_GOOD_BENEFITS:
                        $route[] = route('frontend.goodBenefitsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_CONTACT_US:
                        $route[] = route('frontend.contactUsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_CAF:
                        $route[] = route('frontend.overviewCAFLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_FIX:
                        $route[] = route('frontend.overviewFIXLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_EMF:
                        $route[] = route('frontend.overviewEMFLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_NORMAL_INVESTMENT_CAF:
                        $route[] = route('frontend.normalInvestmentCAFLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_NORMAL_INVESTMENT_FIX:
                        $route[] = route('frontend.normalInvestmentFIXLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_TRADING_GUIDE_CAF:
                        $route[] = route('frontend.tradingGuideCAFLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_TRADING_GUIDE_FIX:
                        $route[] = route('frontend.tradingGuideFIXLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_SIP_SCHEME_CAF:
                        $route[] = route('frontend.sipSchemeCAFLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_SIP_SCHEME_FIX:
                        $route[] = route('frontend.sipSchemeFIXLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_CAF:
                        $route[] = route('frontend.fundPerformanceCAFLang', ['lang' => $this->lang->code, 'fund' => 'dfvn-caf']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_FIX:
                        $route[] = route('frontend.fundPerformanceFIXLang', ['lang' => $this->lang->code, 'fund' => 'dfvn-fix']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_EMF:
                        $route[] = route('frontend.fundPerformanceEMFLang', ['lang' => $this->lang->code, 'fund' => 'dfvn-emf']);
                        break;
                    case EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_AT_AGLANCE:
                        $route[] = route('frontend.managedAccountsAtAGlanceLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_WHY_YOU_NEED_IT:
                        $route[] = route('frontend.managedAccountsWhyYouNeedItLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_FEATURES_BENEFITS:
                        $route[] = route('frontend.managedAccountsFeaturesBenefitsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_FUND_PERFORMANCE:
                        $route[] = route('frontend.managedAccountsFundPerformanceLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_HOW_TO_APPLY:
                        $route[] = route('frontend.managedAccountsHowToApplyLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_AT_AGLANCE:
                        $route[] = route('frontend.investmentConsultingAtAGlanceLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_WHY_YOU_NEED_IT:
                        $route[] = route('frontend.investmentConsultingWhyYouNeedItLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_FEATURES_AND_BENEFITS:
                        $route[] = route('frontend.investmentConsultingFeaturesAndBenefitsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_PERFORMANCE:
                        $route[] = route('frontend.investmentConsultingPerformanceLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_HOW_TO_APPLY:
                        $route[] = route('frontend.investmentConsultingHowToApplyLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_OPEN_ENDED_FUND_BASICS:
                        $route[] = route('frontend.knowledgeOpenEndFundsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FINANCIAL_BASICS:
                        $route[] = route('frontend.financialBasicsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_TOOLS_OF_CALCULATOR:
                        $route[] = route('frontend.toolsOfCalculatorLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FAMILY_BUDGET:
                        $route[] = route('frontend.familyBudgetLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FINANCIAL_STRENGTH:
                        $route[] = route('frontend.financialStrengthLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_VALUE:
                        $route[] = route('frontend.investmentValueLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_SAVING_GOALS:
                        $route[] = route('frontend.savingGoalsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_RISK_ASSESSMENT:
                        $route[] = route('frontend.riskAssessmentLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_OPEN_ENDED_FUND_INTEREST_CALCULATOR:
                        $route[] = route('frontend.openEndedFundInterestCalculator', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_GLOSSARY_OF_TERMS:
                        $route[] = route('frontend.glossaryOfTermsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING:
                        $route[] = route('frontend.investmentConsultingLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_TRADING_SCHEDULE:
                        $route[] = route('frontend.tradingScheduleLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FREQUENT_ASKED_QUESTIONS:
                        $route[] = route('frontend.frequentAskedQuestionsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_FORM_LITERATURE:
                        $route[] = route('frontend.formLiteratureLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_TERMS_OF_USE:
                        $route[] = route('frontend.termsOfUseLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_DISCLAIMERS:
                        $route[] = route('frontend.disclaimersLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_SITEMAP:
                        $route[] = route('frontend.sitemapLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_SEARCH_RESULTS:
                        $route[] = route('frontend.searchResultsLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_HOME:
                        $route[] = route('frontend.homeLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_PAGE404:
                        $route[] = route('frontend.notFoundLang', ['lang' => $this->lang->code]);
                        break;
                    case EnumCommon::TYPE_LAYOUT_INFORMATION_DISCLOSURE:
                        $route[] = route('frontend.informationDisclosureDFVNLang', ['catInfo' => 'DFVN','lang' => $this->lang->code]);
                        break;


                    case EnumCommon::TYPE_LAYOUT_HOMEPAGE:
                        $route[] = route('frontend.home', []);
                        break;

                    case EnumCommon::TYPE_LAYOUT_ABOUT:
                        $route[] = route('frontend.about',['about' => \Illuminate\Support\Facades\Lang::get('routes.about')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_CS:
                        $route[] = route('frontend.cs',['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_GPBH:
                        $route[] = route('frontend.GPBH_index',['giai_phap_bao_hiem' => \Illuminate\Support\Facades\Lang::get('routes.giai_phap_bao_hiem')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING:
                        $route[] = route('frontend.tuyendung_listing', ['tuyendung_listing' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_TUYENDUNG:
                        $route[] = route('frontend.tuyendung', ['tuyendung' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_DFVN:
                        $route[] = route('frontend.dfvn',['dfvn' => \Illuminate\Support\Facades\Lang::get('routes.dfvn')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_THANH_TUU:
                        $route[] = route('frontend.thanh_tuu',['thanh_tuu' => \Illuminate\Support\Facades\Lang::get('routes.thanh_tuu')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_TAP_DOAN:
                        $route[] = route('frontend.tap_doan',['tap_doan' => \Illuminate\Support\Facades\Lang::get('routes.tap_doan')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_QUY_VCSTD:
                        $route[] = route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> \Illuminate\Support\Facades\Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG:
                        $route[] = route('frontend.tuyendung_landing_page',['tuyendung_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_landing_page')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_CONTACT:
                        $route[] = route('frontend.contact',['contact' => \Illuminate\Support\Facades\Lang::get('routes.contact')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING_LDP:
                        $route[] = route('frontend.tuyendung_listing_landing_page', ['tuyendung_listing_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing_landing_page')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_THONG_TIN_QUY_DAU_TU:
                        $route[] = route('frontend.info_quy',['thong_tin_quy_dau_tu' => \Illuminate\Support\Facades\Lang::get('routes.thong_tin_quy_dau_tu')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_SEARCH:
                        $route[] = route('frontend.search', []);
                        break;

                    case EnumCommon::TYPE_LAYOUT_404:
                        $route[] = env('APP_URL').'/404';
                        break;

                    case EnumCommon::TYPE_LAYOUT_CHUONG_TRINH_UU_TIEN_TUYEN_SINH:
                        $route[] = route('frontend.tuyensinh', ['tuyensinh' => \Illuminate\Support\Facades\Lang::get('routes.tuyensinh')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_QUY_MO_DFVN:
                        $route[] = route('frontend.dfvn_quy',['dfvn_quy' => \Illuminate\Support\Facades\Lang::get('routes.dfvn_quy')]);
                        break;

                    case EnumCommon::TYPE_LAYOUT_CALCULATE:
                        $route[] = route('frontend.calculate_tool',['calculate_tool' => \Illuminate\Support\Facades\Lang::get('routes.calculate_tool')]);
                        break;
                    default:
                        $route[] = $row->layout;
                }


                return $route;
            })->addColumn('image', function ($row) {

                $temps = $row->detail()->where('language_id', '=', $this->langIdDefault)->first();

                return $temps ? $temps->image : '';
            })->addColumn('category', function ($row) {
                $temps = [];

                $listCate = $row->category()->with('detail', function($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listCate){
                    foreach ($listCate as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            
            })
            /*
            ->addColumn('tag', function ($row) {
                $temps = [];

                $listTag = $row->tag()->with('detail', function($query) {
                    $query->where('language_id', $this->langIdDefault);
                })->get();

                if ($listTag){
                    foreach ($listTag as $key => $v) {
                        $temps[] = [
                            'data'=> $v->detail->first()->name,
                            'class'=> $key % 2 == 0 ? 'bg-secondary' : 'bg-success',
                        ];
                    }
                }

                return $temps;
            })
            ->addColumn('layout', function ($row) {
                $listLayout = config('global.type_layout');
                $layout = Layout::where('id', $row->layout)->get()->toArray();

                return $layout ? $listLayout[$layout[0]['type']] : '';
            })
            */
            ->addColumn('action', function ($row) {
                $btn  = '<a href="' . route('admin.pages.show', $row->id)
                    . '" class="btn btn-primary btn-sm">View</a> ';
                $btn  .= '<a href="' . route('admin.pages.history', $row->id)
                    . '" class="btn btn-light-danger btn-sm">History</a> ';
                $user = Auth::user();
                if ($user->can('pages-create')) {
                    $btn .= '<a href="' . route('admin.pages.edit', $row->id)
                        . '" class="btn btn-info btn-sm">Edit</a>';
                }

                return $btn;
            })->with([
                "recordsTotal" => $count_total,
                "recordsFiltered" => $countFilter,
            ])->rawColumns(['action'])->make(true);
        }

        if (!is_numeric($id)) {
            return redirect()->route('admin.pages.index')->with('error', 'pages không tồn tại');
        }

        $pages = $this->pagesRepository->findById($id);
        $pages->detail->toArray();

        if (!$pages) {
            return redirect()->route('admin.pages.index')->with('error', 'pages không tồn tại');
        }

        return view('backend.partials.page.show', compact('pages'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $pages
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Page $page)
    {
        $action = 'update';
        $title = "Cập nhật";
        $category = $this->category;
        $tag = $this->tag;

        $language = DB::table('language')->get(['code','name'])->toArray();

        $item = $page;
        $itemDetail = [];
        foreach ($page->detail->toArray() as $detail) {
            $itemDetail[Language::where('id', $detail['language_id'])->first()->code] = $detail;
        }
        $layout = [];
        $listLayout = Layout::all();
        if(!$listLayout->isEmpty()) {
            foreach($listLayout as $c) {
                $layout[$c->id] = $c->name;
            }
        }

        return view('backend.partials.page.create_edit', compact('title', 'action','item','itemDetail', 'layout', 'category', 'tag', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Page             $page
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Page $page)
    {
        request()->validate([
            'name_lang_vi' => 'required',
        ]);

        $data = $request->all();

        if ($data['name_lang_en'] == null){
            $data['name_lang_en'] = $data['name_lang_vi']. ' - English';
        }
        $data['alias_lang_en'] = formatUrl($data['name_lang_en']);
        $data['alias_lang_vi'] = formatUrl($data['name_lang_vi']);

        $data['tag'] = isset($data['tag']) ? $data['tag'] : [];
        $data['category'] = isset($data['category']) ? $data['category'] : [];

        //always inactive when edit => rule from DLVN 25/10
        $data['status'] = 0;

        $this->pagesRepository->update($page->id, $data);

        $page->category()->sync($data['category']);
        $page->tag()->sync($data['tag']);

        $dataDetail = getDetail($data, 1);

        if($dataDetail){
            foreach ($dataDetail as $k => $detail){
                $dataLayout = [];
                // get data layout
                foreach ($detail as $kl => $vl){
                    if (strpos($kl,'layout_') !== false){
                        $dataLayout[$kl] = $vl;
                        unset($detail[$kl]);
                    }
                }
                $detail['data_layout'] = json_encode($dataLayout, true);

                $language = DB::table('language')->where('code', '=', $k)->first();
                $page->detail()->where('language_id','=', $language->id)->update($detail);
            }
        }

        forgetCached('tuyendung_landing_page');
        return redirect()->route('admin.pages.index')->with('success', 'pages updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        //User::find($id)->delete();
        $input = $request->all();

        $pages = $this->pagesRepository->findById($input['id']);
        if($pages){
            if($pages->{$input['name']} == StatusEnum::ACTIVATED()->value || $pages->{$input['name']} == StatusEnum::INACTIVATED()->value)
                $input[$input['name']] = StatusEnum::ACTIVATED()->value - $pages->{$input['name']};

            $input['logs'] = getLogs($pages, $input);
            $pages->update($input);
        }

        return true;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $pages
     *
     * @return \Illuminate\Http\Response
     */
    public function history(int $id)
    {
        $pages = $this->pagesRepository->findById($id);
        if(empty($pages->logs))
            $history = [];
        else
            $history = json_decode($pages->logs, true);
        return view('backend.partials.page.history', compact( 'pages','history'));
    }

    public function _filter($searchBy, $value, &$query)
    {
        $value = trim(addslashes($value));

        if (isset($searchBy) && !empty($searchBy)) {
            foreach ($searchBy as $val) {

                // need
                $val = formatParrams($val);

                if(key($val) == 'category')
                    $query->whereHas('category', function ($query) use($val) {
                        $query->where('category_id', $val);
                    });
                if(key($val) == 'tag')
                    $query->whereHas('tag', function ($query) use($val) {
                        $query->where('tag_id', $val);
                    });

//                if(key($val) == 'layout')
//                    $query->where('layout', $val);
            }
        }
        if (!empty($value)) {

            if(is_numeric($value)){
                $this->_filterColumn('id', $value, $query);
            }else{
                $this->_filterColumn('name', $value, $query);
            }

        }

    }

    function _filterColumn($column, $keyword, &$query)
    {

        if ($column == 'name') {
            $query->whereIn('id', function ($query) use ($keyword) {
                $query->select(DB::raw('page_id'))
                    ->from('pages_detail')
                    ->whereRaw("`language_id` = " . (int)$this->langIdDefault)
                    ->whereRaw("`name` like '%" . $keyword . "%'");
            });
        }
        if ($column == 'id') {

            $query->where('id', $keyword);
        }
    }
}
