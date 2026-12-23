@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/sitemap/css/sitemap.theme.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/otherpages.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/site-map.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css">
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <div>
            <div id="block-breadcrumbs" class="settings-tray-editable block block-system block-system-breadcrumb-block" data-drupal-settingstray="editable">
                <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{$lang}}">Trang chủ </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{$lang}}/sitemap">Site map </a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <main id="content" class="column main-content" role="main">
            <section class="site-map">
                <div>
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="sitemap">
                                <div class="sitemap-message">
                                    <h3>Sitemap</h3>
                                </div>
                                <div class="sitemap-box-menu sitemap-box-menu-main sitemap-box">
                                    <div class="sitemap-content">
                                        <ul class="sitemap-menu">
                                            <li class="first expanded"><a href="{{$lang}}/who-we-are/about-us">{{ __('sitemap.who_we_are') }}</a>
                                                <ul class="sitemap-menu">
                                                    <li class="first leaf"><a href="{{$lang}}/who-we-are/about-us">{{ __('sitemap.about_us') }}</a></li>
                                                    <li class="leaf"><a href="{{$lang}}/who-we-are/our-value">{{ __('sitemap.our_value') }}</a></li>
                                                    <li class="leaf"><a href="{{$lang}}/who-we-are/our-people-and-leadership" title="Đội Ngũ Lãnh Đạo Và Chuyên Gia">{{ __('sitemap.our_people_and_leadership') }}</a></li>
                                                    <li class="leaf"><a href="{{$lang}}/who-we-are/careers">{{ __('sitemap.careers') }}</a></li>
                                                    <li class="last leaf"><a href="{{$lang}}/who-we-are/contact-us">{{ __('sitemap.contact_us') }}</a></li>
                                                </ul>
                                            </li>
                                            <li class="expanded"><a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('sitemap.investment_solutions') }}</a>
                                                <ul class="sitemap-menu">
                                                    <li class="first expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('sitemap.fund_management') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('sitemap.dfvn_caf') }}</a>
                                                                <ul class="sitemap-menu">
                                                                    <li class="first leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('sitemap.info_overview') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-performance">{{ __('sitemap.fund_performance') }}</a></li>
                                                                    <li class="expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{ __('sitemap.investor_guide') }}</a>
                                                                        <ul class="sitemap-menu">
                                                                            <li class="first leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide">{{ __('sitemap.trading_guide') }}</a></li>
                                                                            <li class="last leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{ __('sitemap.account_opening_profile') }}</a></li>
                                                                        </ul>
                                                                    </li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme">{{ __('sitemap.sip_scheme') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents">{{ __('sitemap.fund_documents') }}</a></li>
                                                                    <li class="last leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-reports">{{ __('sitemap.fund_reports') }}</a></li>
                                                                </ul>
                                                            </li>
                                                            <li class="expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="Quỹ DFVN-FIX">{{ __('sitemap.dfvn_fix') }}</a>
                                                                <ul class="sitemap-menu">
                                                                    <li class="first leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="Thông tin tổng quát">{{ __('sitemap.info_overview') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="Hiệu quả hoạt động">{{ __('sitemap.fund_performance') }}</a></li>
                                                                    <li class="expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="Hướng dẫn giao dịch">{{ __('sitemap.investor_guide') }}</a>
                                                                        <ul class="sitemap-menu">
                                                                            <li class="first leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="Hồ sơ mở tài khoản">{{ __('sitemap.account_opening_profile') }}</a></li>
                                                                            <li class="last leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="Giao dịch Chứng chỉ Quỹ">{{ __('sitemap.trading_guide') }}</a></li>
                                                                        </ul>
                                                                    </li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="Chương trình đầu tư định kỳ (SIP)">{{ __('sitemap.(sip)-scheme') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="Tài liệu Quỹ">{{ __('sitemap.fund_documents') }}</a></li>
                                                                    <li class="last leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="Báo cáo Quỹ">{{ __('sitemap.fund_reports') }}</a></li>
                                                                </ul>
                                                            </li>
                                                            <li class="last expanded"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/overview">{{ __('sitemap.dfvn_emf') }}</a>
                                                                <ul class="sitemap-menu">
                                                                    <li class="first leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/overview">{{ __('sitemap.info_overview') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-performance">{{ __('sitemap.fund_performance') }}</a></li>
                                                                    <li class="leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-documents">{{ __('sitemap.fund_documents') }}</a></li>
                                                                    <li class="last leaf"><a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-reports">{{ __('sitemap.fund_reports') }}</a></li>
                                                                </ul>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li class="expanded"><a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('sitemap.portfolio_management') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first leaf"><a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('sitemap.info_overview') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/managed-accounts/why-you-need-it">{{ __('sitemap.why_you_need_it') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/managed-accounts/features-and-benefits">{{ __('sitemap.features_and_benefits') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/managed-accounts/fund-performance">{{ __('sitemap.fund_performance') }}</a></li>
                                                            <li class="last leaf"><a href="{{$lang}}/investment-solutions/managed-accounts/how-to-apply">{{ __('sitemap.how_to_apply') }}</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="last expanded"><a href="{{$lang}}/investment-solutions/investment-consulting/at-a-glance">{{ __('sitemap.investment_consulting') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first leaf"><a href="{{$lang}}/investment-solutions/investment-consulting/at-a-glance">{{ __('sitemap.info_overview') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/investment-consulting/why-you-need-it">{{ __('sitemap.reasons_to_invest') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/investment-consulting/features-and-benefits">{{ __('sitemap.features_and_benefits') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investment-solutions/investment-consulting/performance">{{ __('sitemap.fund_performance') }}</a></li>
                                                            <li class="last leaf"><a href="{{$lang}}/investment-solutions/investment-consulting/how-to-apply">{{ __('sitemap.how_to_apply') }}</a></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                            </li>
                                            <li class="expanded"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('sitemap.investment_knowledge') }}</a>
                                                <ul class="sitemap-menu">
                                                    <li class="first expanded"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('sitemap.knowledge_open_end_funds') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first last leaf"><a href="{{$lang}}/learning-to-Invest/open-ended-fund-basics/what-is-open-ended-fund">{{ __('sitemap.detailed_knowledge_open_end_funds') }}</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="expanded"><a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('sitemap.personal_finance_knowledge') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first last leaf"><a href="{{$lang}}/learning-to-invest/financial-basics/what-is-persional-financial-plan">{{ __('sitemap.detailed_personal_finance_knowledge') }}</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="expanded"><a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('sitemap.tools_of_calculator') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/family-budget">{{ __('sitemap.family_budget') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/financial-strength">{{ __('sitemap.financial_strength') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/investment-value">{{ __('sitemap.investment_value') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/saving-goals">{{ __('sitemap.saving_goals') }}</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/risk-assessment">{{ __('sitemap.risk_assessment') }}</a></li>
                                                            <li class="last leaf"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{ __('sitemap.open_ended_fund_interest_calculator') }}</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="last leaf"><a href="{{$lang}}/learning-to-invest/glossary-of-terms">{{ __('sitemap.glossary_of_terms') }}</a></li>
                                                </ul>
                                            </li>
                                            <li class="expanded"><a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('sitemap.investor_relations') }}</a>
                                                <ul class="sitemap-menu">
                                                    <li class="first expanded"><a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('sitemap.information_disclosure') }}</a>
                                                        <ul class="sitemap-menu">
                                                            <li class="first leaf"><a href="{{$lang}}/investor-relations/information-disclosure/dfvn">DFVN</a></li>
                                                            <li class="leaf"><a href="{{$lang}}/investor-relations/information-disclosure/dfvn-caf">DFVN-CAF</a></li>
                                                            <li class="last leaf"><a href="{{$lang}}/investor-relations/information-disclosure/dfvn-fix" title="DFVN-FiX">DFVN-FIX</a></li>
                                                        </ul>
                                                    </li>
                                                    <li class="leaf"><a href="{{$lang}}/investor-relations/investment-consulting">{{ __('sitemap.register_open_account') }}</a></li>
                                                    <li class="leaf"><a href="{{$lang}}/investor-relations/news">{{ __('sitemap.news') }}</a></li>
                                                    <li class="leaf"><a href="{{$lang}}/investor-relations/trading-schedule">{{ __('sitemap.trading_schedule') }}</a></li>
                                                    <li class="last leaf"><a href="{{$lang}}/investor-relations/frequent-asked-questions">{{ __('sitemap.frequent_asked_questions') }}</a></li>
                                                </ul>
                                            </li>
                                            <li class="leaf"><a href="{{$lang}}/form-literature">{{ __('sitemap.form_literature') }}</a></li>
                                            <li class="last expanded"><a href="" title="iTRUST ONLINE">iTRUST ONLINE</a>
                                                <ul class="sitemap-menu">
                                                    <li class="first leaf"><a href="https://itrust.dfvn.com.vn/register/sign-up" title="Đăng ký iSTRUST" target="_blank" rel="noopener">{{ __('sitemap.register') }}</a></li>
                                                    <li class="last leaf"><a href="https://itrust.dfvn.com.vn/login" title="Đăng nhập iTRUST" target="_blank" rel="noopener">{{ __('sitemap.login') }}</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
