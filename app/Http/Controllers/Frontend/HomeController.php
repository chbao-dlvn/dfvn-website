<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\FundDocument;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\CafFundDocument;
use App\Models\AboutUsMission;
use App\Models\FormLiterature;
use App\Models\InformationDisclosure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Repository\InformationDisclosureRepositoryInterface;
use Illuminate\Support\Facades\DB;
use SimplePie;

class HomeController extends Controller
{
    private   $informationDisclosureRepository;

    public function __construct(InformationDisclosureRepositoryInterface $informationDisclosureRepository)
    {
        $this->informationDisclosureRepository = $informationDisclosureRepository;
    }

    public function index(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_HOME, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $langId = getCurrentLangId();
        $data = [];
        $fundFileHeader = [];
        $portfolioFileHeader = [];
        $fundFile = "Home_Fund_Performance_Line_File";
        $portfolioFile = "Home_Portfolio_Performance_Line_File";

        $dataFundLineChart = $this->GetDataFile($fundFile, $langId);
        $dataPortfolioLineChart = $this->GetDataFile($portfolioFile, $langId);
        if (!empty($dataFundLineChart[0])) {
            for ($i = 0; $i < count($dataFundLineChart[0]); $i++) {
                if ($i == 7 || $i == 9 || $i == 11 || $i == 13 || $i == 15) {
                    $fundFileHeader[] = $dataFundLineChart[0][$i];
                }
            }
        }

        if (!empty($dataPortfolioLineChart[0])) {
            for ($i = 0; $i < count($dataPortfolioLineChart[0]); $i++) {
                if ($i == 7 || $i == 9 || $i == 11 || $i == 13 || $i == 15) {
                    $portfolioFileHeader[] = $dataPortfolioLineChart[0][$i];
                }
            }
        }

        $data['LineChart']['FundFile'] = $fundFile;
        $data['LineChart']['DataFund'] = $dataFundLineChart;
        $data['LineChart']['FundFileHeader'] = $fundFileHeader;

        $data['LineChart']['PortfolioFile'] = $portfolioFile;
        $data['LineChart']['DataPortfolio'] = $dataPortfolioLineChart;
        $data['LineChart']['PortfolioFileHeader'] = $portfolioFileHeader;

        $mSlide = new Slide();
        $listSlide = $mSlide->getSlideByType($langId, EnumCommon::TYPE_SLIDE_HOME);

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.home', [
            'page' => $page,
            'lang' => $lang,
            'data' => $data,
            'slide' => $listSlide,
            'classPage' => 'home-page',
        ]);
    }

    public function GetDataFile($settingName, $lang)
    {
        $data = [];
        $tmp = Setting::getDetailSettingByNameLang($settingName, $lang);
        if ($tmp) {
            $filePath = public_path($tmp[0]->name_detail);
            $data = $this->ReadFile($filePath);
        }

        return $data;
    }

    public function ReadFile($filePath)
    {
        $data = [];
        if (!file_exists($filePath)) {
            return $data;
        }

        if (($handle = fopen($filePath, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $data[] = $row;
            }
            fclose($handle);
        }

        return $data;
    }

    public function aboutUs(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_ABOUT_US, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.about-us', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'about-us-page',
        ]);
    }

    public function aboutUsMore(Request $request)
    {
        $name = $request->route('name', null);
        switch ($name) {
            case 'dai-ichi-life':
                $layoutName = EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE;
                break;
            case 'dai-ichi-life-insurance-company-of-viet-nam':
                $layoutName = EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE_INSURANCE_COMPANY_OF_VIET_NAM;
                break;
            case 'dai-ichi-life-viet-nam-fund-management-company':
                $layoutName = EnumCommon::TYPE_LAYOUT_ABOUT_US_DAI_ICHI_LIFE_VIET_NAM_FUND_MANAGEMENT_COMPANY;
                break;
            default:
                return redirect()->route('frontend.notFound');
                break;
        }

        $mPage = new Page();
        $page = $mPage->getLayoutPage($layoutName, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.about-us-more', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'about-us-content-page',
        ]);
    }

    public function ourValue(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_OUR_VALUE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $current_language = App::getLocale();

        $aboutUsMissions = AboutUsMission::where('langcode', $current_language)->get();

        return view('frontend.home.our-value', [
            'page' => $page,
            'lang' => $lang,
            'aboutUsMissions' => $aboutUsMissions,
            'classPage' => 'our-value-page'
        ]);
    }

    public function ourPeopleAndLeadership(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_OUR_PEOPLE_AND_LEADERSHIP, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.our-people-and-leadership', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'our-people-page'
        ]);
    }

    public function executiveOfficers(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_EXECUTIVE_OFFICERS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.executive-officers', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'our-people-page'
        ]);
    }

    public function careers(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CAREERS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.careers', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'careers-page'
        ]);
    }

    public function knowledgeOpenEndFunds(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_OPEN_ENDED_FUND_BASICS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.knowledge-funds', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'open-ended-fund-basics',
            'classPage' => 'knowledge-funds'
        ]);
    }

    public function familyBudget(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FAMILY_BUDGET, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.family-budget', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'family-budget',
            'classPage' => 'family-budget-page'
        ]);
    }

    public function toolsOfCalculator(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TOOLS_OF_CALCULATOR, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.tools-of-calculator', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'tools-of-calculator',
            'classPage' => 'toc-page'
        ]);
    }

    public function glossaryOfTerms(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_GLOSSARY_OF_TERMS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.glossary-of-terms', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'glossary-of-terms',
            'classPage' => 'glossary-page'
        ]);
    }

    public function financialBasics(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FINANCIAL_BASICS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.financial-basics', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'financial-basics',
            'classPage' => 'glossary-page'
        ]);
    }

    public function financialStrength(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FINANCIAL_STRENGTH, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.financial-strength', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'financial-strength',
            'classPage' => ''
        ]);
    }

    public function investmentValue(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_VALUE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.investment-value', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'investment-value',
            'classPage' => ''
        ]);
    }

    public function savingGoals(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SAVING_GOALS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.saving-goals', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'saving-goals',
            'classPage' => 'saving-goals-page'
        ]);
    }

    public function riskAssessment(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_RISK_ASSESSMENT, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.risk-assessment', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'risk-assessment',
            'classPage' => ''
        ]);
    }

    public function openEndedFundInterestCalculator(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_OPEN_ENDED_FUND_INTEREST_CALCULATOR, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.open-ended-fund-interest-calculator', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'open-ended-fund-interest-calculator',
            'classPage' => ''
        ]);
    }

    public function investmentConsulting(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function investmentConsultingAtAGlance(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_AT_AGLANCE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting-at-a-glance', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'at-a-glance',
            'classPage' => ''
        ]);
    }

    public function investmentConsultingWhyYouNeedIt(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_WHY_YOU_NEED_IT, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting-why-you-need-it', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'why-you-need-it',
            'classPage' => ''
        ]);
    }

    public function investmentConsultingFeaturesAndBenefits(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_FEATURES_AND_BENEFITS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting-features-and-benefits', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'features-and-benefits',
            'classPage' => ''
        ]);
    }

    public function investmentConsultingPerformance(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_PERFORMANCE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting-performance', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'performance',
            'classPage' => ''
        ]);
    }

    public function investmentConsultingHowToApply(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTMENT_CONSULTING_HOW_TO_APPLY, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.investment-consulting-how-to-apply', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'how-to-apply',
            'classPage' => ''
        ]);
    }

    public function tradingSchedule(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TRADING_SCHEDULE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.trading-schedule', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'trading-schedule',
            'classPage' => 'trading-schedule-page'
        ]);
    }

    public function frequentAskedQuestions(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FREQUENT_ASKED_QUESTIONS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.frequent-asked-questions', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'frequent-asked-questions',
            'classPage' => ''
        ]);
    }

    public function formLiterature(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FORM_LITERATURE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $current_language = App::getLocale();

        $mPage = new FormLiterature();
        $listFormLiterature = $mPage->getFormLiteratureList($current_language == 'vi' ? 1 : 2)->groupBy('sub_category');

        return view('frontend.home.form-literature', [
            'page' => $page,
            'lang' => $lang,
            'listFormLiterature' => $listFormLiterature,
            'classPage' => 'form-literature-page'
        ]);
    }

    public function learningDetails(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_OPEN_ENDED_FUND_BASICS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $learningDetailsSlug = $request->route('learningDetails', null);

        switch ($learningDetailsSlug) {
            case 'what-is-open-ended-fund':
                $viewName = 'frontend.home.what-is-open-ended-fund';
                break;
            case 'who-is-the-open-ended-fund-suitable-for':
                $viewName = 'frontend.home.who-is-the-open-ended-fund-suitable-for';
                break;
            case 'how-to-invest-in-the-open-ended-fund':
                $viewName = 'frontend.home.how-to-invest-in-the-open-ended-fund';
                break;
            case 'what-is-benefits-of-open-ended-fund':
                $viewName = 'frontend.home.what-is-benefits-of-open-ended-fund';
                break;
            default:
                $viewName = 'frontend.home.how-is-a-potentinal-open-ended-fund-growth';
                break;
        }

        return view($viewName, [
            'page' => $page,
            'lang' => $lang,
            'function' => $learningDetailsSlug,
            'classPage' => 'learning-details-page'
        ]);
    }

    public function financialBasicsDetails(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FINANCIAL_BASICS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $financialBasicsDetailsSlug = $request->route('financialBasicsDetails', null);
        switch ($financialBasicsDetailsSlug) {
            case 'events-and-the-stock-market':
                $viewName = 'frontend.home.events-and-the-stock-market';
                break;
            case 'steps-for-personal-financial-planning':
                $viewName = 'frontend.home.steps-for-personal-financial-planning';
                break;
            case 'why-personal-financial-planning':
                $viewName = 'frontend.home.why-personal-financial-planning';
                break;
            case 'the-magic-of-compound-interest':
                $viewName = 'frontend.home.the-magic-of-compound-interest';
                break;
            case 'tools-to-implement-personal-financial-planning-from-DFVN':
                $viewName = 'frontend.home.tools-to-implement-personal-financial-planning-from-DFVN';
                break;
            case 'what-is-persional-financial-plan':
                $viewName = 'frontend.home.what-is-persional-financial-plan';
                break;
            default:
                $viewName = 'frontend.home.what-is-persional-financial-plan';
                break;
        }
        return view($viewName, [
            'page' => $page,
            'lang' => $lang,
            'function' => $financialBasicsDetailsSlug,
            'classPage' => 'learning-details-page'
        ]);
    }

    public function informationDisclosureDFVN(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INFORMATION_DISCLOSURE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $langId = getCurrentLangId();
        $queryParrams = $request->all();
        $cateInfomationParram = $request->route('catInfo', 'DFVN');

        $cateInfomationDisclo = '';
        $search = '';
        $cate = 'All';
        $year = 'All';

        if (!empty($cateInfomationParram)) {
            $cateInfomationDisclo = strtoupper($cateInfomationParram);
        }
        if (!empty($queryParrams['search'])) {
            $search = $queryParrams['search'];
        }

        if (!empty($queryParrams['cate'])) {
            $cate = $queryParrams['cate'];
        }

        if (!empty($queryParrams['year'])) {
            $year = $queryParrams['year'];
        }

        $listInfomationDisclosure = $this->informationDisclosureRepository->getListInfomationDisclosure($langId, $paginate = 6, $cateInfomationDisclo, $search, $cate, $year);

        return view('frontend.home.information-disclosure-dfvn', [
            'page' => $page,
            'lang' => $lang,
            'listInfomationDisclosure' => $listInfomationDisclosure,
            'fund' => $cateInfomationParram,
            'search' => $search,
            'cate' => $cate,
            'year' => $year,
            'classPage' => ''
        ]);
    }

    public function informationDisclosureDFVNDetail(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INFORMATION_DISCLOSURE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        $langId = getCurrentLangId();
        $informationDisclosureId = $request->route('id');

        $informationDisclosure = $this->informationDisclosureRepository->getInfomationDisclosureDetailbyId($informationDisclosureId, $langId );
        if (!$informationDisclosure) {
            $informationDisclosure = $this->informationDisclosureRepository->getInfomationDisclosureDetailbyId($informationDisclosureId, $langId == 1 ? 2 : 1 );
            if (!$informationDisclosure)
                return redirect()->route('frontend.notFound');
        }

        return view('frontend.home.information-disclosure-detail', [
            'page' => $page,
            'lang' => $lang,
            'informationDisclosureDetail' => $informationDisclosure,
            'classPage' => 'info-detail-page'
        ]);
    }

    public function dfvnCafOverview($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_CAF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.dfvn-caf-overview', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'our-value-page'
        ]);
    }

    public function normalInvestmentCAF($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_NORMAL_INVESTMENT_CAF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.normal-investment-caf', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function tradingGuideCAF($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TRADING_GUIDE_CAF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.trading-guide-caf', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function sipSchemeCAF($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SIP_SCHEME_CAF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.sip-scheme-caf', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }


    public function dfvnFixOverview($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_FIX, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.dfvn-fix-overview', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function normalInvestmentFIX($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_NORMAL_INVESTMENT_FIX, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.normal-investment-fix', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function tradingGuideFIX($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TRADING_GUIDE_FIX, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.trading-guide-fix', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function sipSchemeFIX($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SIP_SCHEME_FIX, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.sip-scheme-fix', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function dfvnEMFOverview($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_OVERVIEW_EMF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.dfvn-emf-overview', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function managedAccountsAtAGlance($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_AT_AGLANCE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.managed-accounts-at-a-glance', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'at-a-glance',
            'classPage' => ''
        ]);
    }

    public function managedAccountsWhyYouNeedIt($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_WHY_YOU_NEED_IT, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.managed-accounts-why-you-need-it', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'why-you-need-it',
            'classPage' => ''
        ]);
    }

    public function managedAccountsFeaturesBenefits($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_FEATURES_BENEFITS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.managed-accounts-features-and-benefits', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'features-and-benefits',
            'classPage' => ''
        ]);
    }

    public function managedAccountsFundPerformance($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_FUND_PERFORMANCE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.managed-accounts-fund-performance', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'fund-performance',
            'classPage' => ''
        ]);
    }

    public function managedAccountsHowToApply($lang)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_MANAGED_ACCOUNTS_HOW_TO_APPLY, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.managed-accounts-how-to-apply', [
            'page' => $page,
            'lang' => $lang,
            'function' => 'how-to-apply',
            'classPage' => ''
        ]);
    }

    public function notFound(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_PAGE404, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view(
            'frontend.home.404',
            [
                'page' => $page,
                'lang' => $lang,
                'classPage' => ''
            ]
        );
    }

    public function termsOfUse(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TERMS_OF_USE, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.terms-of-use', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function disclaimers(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_DISCLAIMERS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.disclaimers', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => ''
        ]);
    }

    public function sitemap(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SITEMAP, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.sitemap', [
            'page' => $page,
            'lang' => $lang,
            'classPage' => 'site-map-page'
        ]);
    }

    public function fundDocuments($page, $lang, Request $request, $categoryKeyName, $viewName)
    {
        $current_language = App::getLocale();
        $queryParams = $request->all();

        $search = $queryParams['search'] ?? '';
        $year = $queryParams['year'] ?? null;

        $mPage = new FundDocument();
        $listFundDocument = $mPage->getFundDocumentsByCate($current_language, $paginate = 6, $search, $categoryKeyName, $year);

        return view($viewName, [
            'page' => $page,
            'lang' => $lang,
            'listFundDocument' => $listFundDocument,
            'search' => $search,
            'year' => $year,
            'classPage' => ''
        ]);
    }

    public function fundDocumentsCAF(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_DOCUMENTS_CAF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return $this->fundDocuments($page, $lang, $request, 'caf', 'frontend.home.fund-documents-caf');
    }

    public function fundDocumentsFIX(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_DOCUMENTS_FIX, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return $this->fundDocuments($page, $lang, $request, 'fix', 'frontend.home.fund-documents-fix');
    }

    public function fundDocumentsEMF(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_FUND_DOCUMENTS_EMF, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return $this->fundDocuments($page, $lang, $request, 'emf', 'frontend.home.fund-documents-emf');
    }


    public function searchResults(Request $request)
    {
        $langId = getCurrentLangId();
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SEARCH_RESULTS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');
        $queryParrams = $request->all();
        $searchVal = '';
        $arrWord = array();
        if (!empty($queryParrams['searchVal'])) {
            $searchVal = $queryParrams['searchVal'];
            $arrWord = explode(" ", $queryParrams['searchVal']);;
        }
        $queryNews = DB::table('dfvn_news')
            ->select([
                // 'dfvn_infomation_disclosure.*',
                'dfvn_news_detail.dfvn_news_id as id',
                'dfvn_news_detail.language_id',
                'dfvn_news_detail.name',
                'dfvn_news_detail.description',
            ])
            ->join('dfvn_news_detail', 'dfvn_news.id', '=', 'dfvn_news_detail.dfvn_news_id')
            ->where('dfvn_news_detail.language_id', '=', $langId)
            ->where(function ($query) use ($arrWord) {
                foreach ($arrWord as $keyWord => $word) {
                    if (!empty($word)) {
                        $query = $query->orWhere('dfvn_news_detail.name', 'like', '% ' . $word . ' %')
                            ->orWhere('dfvn_news_detail.description', 'like', '% ' . $word . ' %');
                    }
                }
            });
        // $mergedQuery  = $queryNews->union($queryFundReports);
        $paginate = $queryNews->paginate(5);
        $items    = $paginate->items();
        foreach ($items as $key => $item) {
            $name        = $item->name;
            $description =    strip_tags(str_replace(array("\r", "\n"), '', $item->description));
            $results = [];
            foreach ($arrWord as $keyWord => $wordVal) {
                if (!empty($wordVal)) {
                    // Xử lý cho Description
                    $matches = [];
                    $pattern = '/(?:\S+\s+){0,10}\b' . preg_quote($wordVal, '/') . '\b(?:\s+\S+){0,10}/i';
                    preg_match_all($pattern, $description, $matches);
                    foreach ($matches[0] as $match) {
                        // Loại bỏ thẻ HTML
                        $cleanedMatch = strip_tags($match);
                        // Tách chuỗi thành mảng từ, loại bỏ các khoảng trắng thừa
                        $words = preg_split('/\s+/', $cleanedMatch);
                        // Sử dụng array_map để kiểm tra từng phần tử và thay đổi "DFVN-CAF" thành "<strong>DFVN-CAF</strong>"
                        $words = array_map(function ($item) use ($wordVal) {
                            if (strtolower($item) == strtolower($wordVal)) {
                                return '<strong>' . $item . '</strong>';
                            }
                            return $item;
                        }, $words);
                        $words[0] = '...' . $words[0];
                        if (count($words) > 0) {
                            $results[] = implode(' ', $words);
                        }
                    }
                    // Xử lý cho Name
                    $matches = [];
                    $pattern = '/(?:\S+\s+){0,10}\b' . $wordVal . '\b(?:\s+\S+){0,10}/';
                    preg_match_all($pattern, $name, $matches);
                    foreach ($matches[0] as $match) {
                        // Loại bỏ thẻ HTML
                        $cleanedMatch = strip_tags($match);
                        // Tách chuỗi thành mảng từ, loại bỏ các khoảng trắng thừa
                        $words = preg_split('/\s+/', $cleanedMatch);
                        // Sử dụng array_map để kiểm tra từng phần tử và thay đổi "DFVN-CAF" thành "<strong>DFVN-CAF</strong>"
                        $words = array_map(function ($item) use ($wordVal) {
                            if ($item == $wordVal) {
                                return '<strong>' . $item . '</strong>';
                            }
                            return $item;
                        }, $words);
                        $words[0] = '...' . $words[0];
                        if (count($words) > 0) {
                            $results[] = implode(' ', $words);
                        }
                    }
                }
            }
            $item->search_result_html = implode('', $results);
        }
        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }
        return view('frontend.home.search-results', [
            'classPage' => '',
            'page' => $page,
            'lang' => $lang,
            'paginate' => $paginate,
            'items' => $items,
            'searchVal' => $searchVal,
        ]);
    }

    public function teamwork(Request $request)
    {
        $langId = getCurrentLangId();
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CAREERS_TEAMWORK, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.teamwork', [
            'classPage' => 'careers-why-dfvn-page',
            'page' => $page,
            'lang' => $lang,
        ]);
    }

    public function personalDevelopment(Request $request)
    {
        $langId = getCurrentLangId();
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CAREERS_PERSONAL_DEVELOPMENT, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.personal-development', [
            'classPage' => 'careers-why-dfvn-page',
            'page' => $page,
            'lang' => $lang,
        ]);
    }

    public function goodBenefits(Request $request)
    {
        $langId = getCurrentLangId();
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CAREERS_GOOD_BENEFITS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $lang = $request->route('lang', null);
        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.good-benefits', [
            'classPage' => 'careers-why-dfvn-page',
            'page' => $page,
            'lang' => $lang,
        ]);
    }
}
