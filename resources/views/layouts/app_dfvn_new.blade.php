<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @if(env('APP_ENV') == 'production')
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-P39QVTT');</script>
        <!-- End Google Tag Manager -->
        <!-- Hotjar Tracking Code for https://beta.dai-ichi-life.com.vn/ -->
        <script>
            (function(h,o,t,j,a,r){
                h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
                h._hjSettings={hjid:3633176,hjsv:6};
                a=o.getElementsByTagName('head')[0];
                r=o.createElement('script');r.async=1;
                r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
                a.appendChild(r);
            })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
        </script>
    @endif

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="title" content="@yield('title', 'Daiichi Life Fund Management Company')">
    <meta name="description" content="@yield('description','Daiichi Life Fund Management Company')">
    <meta name="keywords" content="@yield('keyword','Daiichi Life Fund Management Company')">
    <meta name="url" content="{{ url()->current() }}">
    <meta name="image" content="@yield('image',env('APP_URL').'/storage/fileupload/1/files/dfvn_favicon.png')">
    <link rel="canonical" href="{{ url()->current() }}">
    @if(getSetting('global_robot',['value'=>0]) ==0)
        <meta name="robots" content="none">{{--lên real đổi lại all--}}
    @else
        <meta name="robots" content="all">
    @endif
    <meta name="author" content="Daiichi Life Vietnam">
    <meta name="publisher" content="Daiichi Life">
    <meta name="lang" content="{{ str_replace('_', '-', app()->getLocale()) }}">

    <meta property="og:title" content="@yield('title', 'Daiichi Life Fund Management Company')" />
    <meta property="og:description" content="@yield('description','Daiichi Life Fund Management Company')" />
    <meta property="og:keywords" content="@yield('keyword','Daiichi Life Fund Management Company')" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="@yield('image',env('APP_URL').'/storage/fileupload/1/files/dfvn_favicon.png')" />
    <meta property="og:site_name" content="@yield('title', 'Daiichi Life Fund Management Company')" />
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta property="og:type" content="article" />

    <meta name="twitter:title" content="@yield('title', 'Daiichi Life Fund Management Company')">
    <meta name="twitter:description" content="@yield('description','Daiichi Life Fund Management Company')">
    <meta name="twitter:keywords" content="@yield('keyword','Daiichi Life Fund Management Company')">
    <meta name="twitter:image" content="@yield('image',env('APP_URL').'/storage/fileupload/1/files/dfvn_favicon.png')">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@Daiichi Life Vietnam">
    <meta name="twitter:creator" content="@Daiichi Life Vietnam">
    <link rel="shortcut icon" href="{{ Vite::asset('resources/backend/images/logo/favicon.ico') }}" type="image/x-icon">
    <link rel="shortlink" href="{{ url()->current() }}" />

    <title>@yield('title', 'Daiichi Life Fund Management Company')</title>
    
    <link rel="stylesheet" media="all" href="//fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&amp;display=swap&amp;selection.subset=vietnamese" />
    <link rel="stylesheet" media="all" href="/dfvn/modules/floating_menu/css/floating_menu.css">
    <link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/system/components/js.module.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/base/elements.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/layout.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/form.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/site-footer.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/breadcrumb.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/main-content.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/table.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/dropbutton.component.css" />
    
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-home/home.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-memberfund/memberfund.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-fundmanagement/fundmanagement.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-fundmanagement/caf-performance.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-fundmanagement/emf-performance.css">   
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-toc/toc.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-longbanner/longbanner.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/colors.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/main.css">
    <link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/views/views.module.css">
    <link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/system/components/align.module.css">
    @yield('styles')
    @vite([
        'resources/frontend/sass/page/partials/_support_setting-form.scss',
        ])
</head>

<body class="layout-no-sidebars">
    <div class="dialog-off-canvas-main-canvas" data-off-canvas-main-canvas>
        <div class="{{$classPage ?? ''}}">
            <header id="header" class="header" role="banner" aria-label="Site header">
                <div class="overlay"></div>
                <div class="container-custom">
                    <nav class="navigation">
                        <div class="bars open-close-menu">
                            <div class="box">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </div>
                        <a href="{{$lang}}/" title="{{__('menu.home')}}" class="nav-logo">
                            <img src="/dfvn/sites/default/files/logo_1.svg" alt="{{__('menu.home')}}" />
                        </a>
                        <div class="nav-content">
                            <div class="menu-toggle-target menu-toggle-target-show" id="show-block-dfvn-main-menu"></div>
                            <div class="menu-toggle-target" id="hide-block-dfvn-main-menu"></div>
                            <div class="close-menu open-close-menu">
                            {{--<img src="/dfvn/themes/dfvn/images/arrow-close-menu.png" alt="close menu">--}}
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.26 15.53L9.73999 12L13.26 8.46997" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2F3340" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            </div>
                            <ul class="clearfix nav-menu">
                                <li>
                                    <a href="{{ $lang }}/who-we-are/about-us">{{__('menu.who_we_are')}}</a>
                                    <ul class="nav-sub">
                                        <li>
                                            <a href="{{ $lang }}/who-we-are/about-us">{{__('menu.about_us')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/who-we-are/our-value">{{__('menu.our_value')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/who-we-are/our-people-and-leadership">{{__('menu.our_people_and_leadership')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/who-we-are/careers" >{{__('menu.careers')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/who-we-are/contact-us">{{__('menu.contact_us')}}</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/at-a-glance">{{__('menu.investment_solutions')}}</a>
                                    <ul class="nav-sub">
                                        <li>
                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/overview">{{__('menu.fund_management')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/overview">{{__('menu.dfvn_caf')}}</a>
                                                    <ul class="nav-sub">
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/overview">{{__('menu.info_overview')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/fund-performance">{{__('menu.fund_performance')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{__('menu.investor_guide')}}</a>
                                                            <ul class="nav-sub">
                                                                <li>
                                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide">{{__('menu.trading_guide')}}</a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{__('menu.account_opening_profile')}}</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/sip-scheme">{{__('menu.sip_scheme')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/fund-documents">{{__('menu.fund_documents')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/fund-reports">{{__('menu.fund_reports')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/overview">{{__('menu.dfvn_fix')}}</a>
                                                    <ul class="nav-sub">
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/overview">{{__('menu.info_overview')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/fund-performance">{{__('menu.fund_performance')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment">{{__('menu.investor_guide')}}</a>
                                                            <ul class="nav-sub">
                                                                <li>
                                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment">{{__('menu.account_opening_profile')}}</a>
                                                                </li>
                                                                <li>
                                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide">{{__('menu.trading_guide')}}</a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/sip-scheme">{{__('menu.(sip)-scheme')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/fund-documents">{{__('menu.fund_documents')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/fund-reports">{{__('menu.fund_reports')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/overview">{{__('menu.dfvn_emf')}}</a>
                                                    <ul class="nav-sub">
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/overview">{{__('menu.info_overview')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/fund-performance">{{__('menu.fund_performance')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/fund-documents">{{__('menu.fund_documents')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/fund-reports">{{__('menu.fund_reports')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investment-solutions/managed-accounts/at-a-glance">{{__('menu.portfolio_management')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/at-a-glance">{{__('menu.info_overview')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/why-you-need-it">{{__('menu.why_you_need_it')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/features-and-benefits">{{__('menu.features_and_benefits')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/fund-performance">{{__('menu.fund_performance')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/managed-accounts/how-to-apply">{{__('menu.how_to_apply')}}</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investment-solutions/investment-consulting/at-a-glance">{{__('menu.investment_consulting')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/investment-consulting/at-a-glance">{{__('menu.info_overview')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/investment-consulting/why-you-need-it">{{__('menu.reasons_to_invest')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/investment-consulting/features-and-benefits">{{__('menu.features_and_benefits')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/investment-consulting/performance">{{__('menu.fund_performance')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investment-solutions/investment-consulting/how-to-apply">{{__('menu.how_to_apply')}}</a>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ $lang }}/learning-to-invest/open-ended-fund-basics">{{__('menu.investment_knowledge')}}</a>
                                    <ul class="nav-sub">
                                        <li>
                                            <a href="{{ $lang }}/learning-to-invest/open-ended-fund-basics">{{__('menu.knowledge_open_end_funds')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/open-ended-fund-basics/what-is-open-ended-fund">{{__('menu.detailed_knowledge_open_end_funds')}}</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/learning-to-invest/financial-basics">{{__('menu.personal_finance_knowledge')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/financial-basics/what-is-persional-financial-plan">{{__('menu.detailed_personal_finance_knowledge')}}</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/learning-to-invest/tools-of-calculator">{{__('menu.tools_of_calculator')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/family-budget">{{__('menu.family_budget')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/financial-strength">{{__('menu.financial_strength')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/investment-value">{{__('menu.investment_value')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/saving-goals">{{__('menu.saving_goals')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/risk-assessment">{{__('menu.risk_assessment')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{__('menu.open_ended_fund_interest_calculator')}}</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/learning-to-invest/glossary-of-terms">{{__('menu.glossary_of_terms')}}</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn">{{__('menu.investor_relations')}}</a>
                                    <ul class="nav-sub">
                                        <li>
                                            <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn">{{__('menu.information_disclosure')}}</a>
                                            <ul class="nav-sub">
                                                <li>
                                                    <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn">DFVN</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn-caf">DFVN-CAF</a>
                                                </li>
                                                <li>
                                                    <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn-fix">DFVN-FIX</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investor-relations/investment-consulting">{{__('menu.register_open_account')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investor-relations/news">{{__('menu.news')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investor-relations/trading-schedule">{{__('menu.trading_schedule')}}</a>
                                        </li>
                                        <li>
                                            <a href="{{ $lang }}/investor-relations/frequent-asked-questions">{{__('menu.frequent_asked_questions')}}</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ $lang }}/form-literature">{{__('menu.form_literature')}}</a>
                                </li>
                                <li>
                                    <a href="" title="iTRUST ONLINE">iTRUST ONLINE</a>
                                    <ul class="nav-sub">
                                        <li>
                                            <a href="https://itrust.dfvn.com.vn/register/sign-up" title="Đăng ký iSTRUST" target="_blank" rel="noopener">{{__('menu.register')}}</a>
                                        </li>
                                        <li>
                                            <a href="https://itrust.dfvn.com.vn/login" title="Đăng nhập iTRUST" target="_blank" rel="noopener">{{__('menu.login')}}</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                            <div id="block-floatingmenu" class="block block-floating-menu block-floating-menu-block">
                                <div class="contact-right">
                                    <ul>
                                        <li class="floating-menu-li">
                                            <div id="floating-menu-id" class="">
                                                <div id="floating-menu-item-id" href="mailto:dfvn_cs@daiichilife.com.vn" class="floating-menu-item">
                                                    {{--<img alt="Floating Menu" src="/dfvn/sites/default/files/icon-mail_1.png"></img>--}}
                                                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M17 9L13.87 11.5C12.84 12.32 11.15 12.32 10.12 11.5L7 9" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M2 16.5H8" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M2 12.5H5" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                        <path d="M2 8.5C2 5 4 3.5 7 3.5H17C20 3.5 22 5 22 8.5V15.5C22 19 20 20.5 17 20.5H7" stroke="#2F3340" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </svg>
                                                </div>
                                                <div id="floating-menu-item-hover-id" class="floating-menu-item-hover">
                                                    <div class="floating-menu-item-content">
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <ul>
                                        <li class="floating-menu-li">
                                            <div id="floating-menu-id" class="">
                                                <div id="floating-menu-item-id" href="https://zalo.me/1543194301621165345" class="floating-menu-item">
                                                    <img alt="Floating Menu" src="/dfvn/sites/default/files/Zalo full.jpg"></img>
                                                </div>
                                                <div id="floating-menu-item-hover-id" class="floating-menu-item-hover">
                                                    <div class="floating-menu-item-content">
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <ul>
                                        <li class="floating-menu-li">
                                            <div id="floating-menu-id" class="">
                                                <div id="floating-menu-item-id" href="tel:(84-28) 3810 088" class="floating-menu-item">
                                                {{--<img alt="Floating Menu" src="/dfvn/sites/default/files/icon-phone.png"></img>--}}
                                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M18.5 9C18.5 8.4 18.03 7.48 17.33 6.73C16.69 6.04 15.84 5.5 15 5.5" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M22 9C22 5.13 18.87 2 15 2" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M21.97 18.33C21.97 18.69 21.89 19.06 21.72 19.42C21.55 19.78 21.33 20.12 21.04 20.44C20.55 20.98 20.01 21.37 19.4 21.62C18.8 21.87 18.15 22 17.45 22C16.43 22 15.34 21.76 14.19 21.27C13.04 20.78 11.89 20.12 10.75 19.29C9.6 18.45 8.51 17.52 7.47 16.49C6.44 15.45 5.51 14.36 4.68 13.22C3.86 12.08 3.2 10.94 2.72 9.81C2.24 8.67 2 7.58 2 6.54C2 5.86 2.12 5.21 2.36 4.61C2.6 4 2.98 3.44 3.51 2.94C4.15 2.31 4.85 2 5.59 2C5.87 2 6.15 2.06 6.4 2.18C6.66 2.3 6.89 2.48 7.07 2.74L9.39 6.01C9.57 6.26 9.7 6.49 9.79 6.71C9.88 6.92 9.93 7.13 9.93 7.32C9.93 7.56 9.86 7.8 9.72 8.03C9.59 8.26 9.4 8.5 9.16 8.74L8.4 9.53C8.29 9.64 8.24 9.77 8.24 9.93C8.24 10.01 8.25 10.08 8.27 10.16C8.3 10.24 8.33 10.3 8.35 10.36C8.53 10.69 8.84 11.12 9.28 11.64C9.73 12.16 10.21 12.69 10.73 13.22C11.27 13.75 11.79 14.24 12.32 14.69C12.84 15.13 13.27 15.43 13.61 15.61C13.66 15.63 13.72 15.66 13.79 15.69C13.87 15.72 13.95 15.73 14.04 15.73C14.21 15.73 14.34 15.67 14.45 15.56L15.21 14.81C15.46 14.56 15.7 14.37 15.93 14.25C16.16 14.11 16.39 14.04 16.64 14.04C16.83 14.04 17.03 14.08 17.25 14.17C17.47 14.26 17.7 14.39 17.95 14.56L21.26 16.91C21.52 17.09 21.7 17.3 21.81 17.55C21.91 17.8 21.97 18.05 21.97 18.33Z" stroke="#2F3340" stroke-width="1.5" stroke-miterlimit="10"/>
                                                </svg>
                                                </div>
                                                <div id="floating-menu-item-hover-id" class="floating-menu-item-hover">
                                                    <div class="floating-menu-item-content">
                                                        <div class="floating-menu-item-close">
                                                            <h3 class="floating-menu-h5">Liên hệ</h3>
                                                            <div class="hotline">Điện thoại</div>
                                                            <div class="hotline">(+84-28) 3810 0888 - Ext: 5555</div>
                                                            <div class="hotline">Hotline</div>
                                                            <div class="hotline">(+84) 983 070 481</div>
                                                            <a class="contact-link" href="/who-we-are/contact-us">Biểu mẫu liên hệ</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <ul>
                                        <li class="floating-menu-li">
                                            <div id="floating-menu-id" class="">
                                                <div id="floating-menu-item-id" href="/investor-relations/investment-consulting" class="floating-menu-item">
                                                {{--<img alt="Floating Menu" src="/dfvn/sites/default/files/create-acc_1.png"></img>--}}
                                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M13.1912 19.03C10.8803 19.03 7.30512 19.03 6.16455 18.6738C6.37076 16.2368 8.87345 14.3152 11.9198 14.3152C12.5826 14.3152 14.5428 14.3152 16.1124 15.4318" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M15.2755 8.32565C15.2755 10.1816 13.7758 11.6907 11.9199 11.6907C10.064 11.6907 8.56421 10.1816 8.56421 8.32565C8.56421 6.46973 10.064 4.96997 11.9199 4.96997C13.7758 4.96997 15.2755 6.46973 15.2755 8.32565Z" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M12.2131 22H9C7.78 22 6.74 21.88 5.86 21.62C3.14 20.85 2 18.78 2 15V9C2 4 4 2 9 2H15C20 2 22 4 22 9V12.458" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M19.4496 15.8301L15.9095 19.3701C15.7695 19.5101 15.6395 19.7701 15.6095 19.9601L15.4195 21.3101C15.3495 21.8001 15.6895 22.1401 16.1795 22.0701L17.5295 21.8801C17.7195 21.8501 17.9895 21.7201 18.1195 21.5801L21.6595 18.0401C22.2695 17.4301 22.5595 16.7201 21.6595 15.8201C20.7695 14.9301 20.0596 15.2201 19.4496 15.8301Z" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M18.9397 16.3401C19.2397 17.4201 20.0797 18.2601 21.1597 18.5601" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                </div>
                                                <div id="floating-menu-item-hover-id" class="floating-menu-item-hover">
                                                    <div class="floating-menu-item-content">
                                                        <div class="floating-menu-item-close opening-account-qr"><img alt="QR code" data-entity-type="file" data-entity-uuid="452dfa6d-87ba-4a2e-b514-74243541ca74" src="/dfvn/sites/default/files/dfvn_qrcode.png" /><a class="contact-link" href="/investor-relations/investment-consulting">{{__('menu.register_open_account')}}</a></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="nav-right">
                                <ul>
                                    <li>
                                        <a href="#">
                                            {{--
                                            <img class="global-normal" src="/dfvn/themes/dfvn/images/icon-global.png" alt="icon">
                                            <img class="global-white" src="/dfvn/themes/dfvn/images/icon-global-white.png" alt="icon">
                                            --}}
                                            <svg class="global-normal" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.99961 3H8.99961C7.04961 8.84 7.04961 15.16 8.99961 21H7.99961" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M15 3C16.95 8.84 16.95 15.16 15 21" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 16V15C8.84 16.95 15.16 16.95 21 15V16" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 9.0001C8.84 7.0501 15.16 7.0501 21 9.0001" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <svg class="global-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.99961 3H8.99961C7.04961 8.84 7.04961 15.16 8.99961 21H7.99961" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M15 3C16.95 8.84 16.95 15.16 15 21" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 16V15C8.84 16.95 15.16 16.95 21 15V16" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M3 9.0001C8.84 7.0501 15.16 7.0501 21 9.0001" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span id="lang">@if($lang == '/en') EN @else VI @endif</span>
                                            <i class="fas fa-caret-down"></i>
                                        </a>
                                        <ul class="links nav-language">
                                            <li class="en"><a href="/en" class="language-link">English</a></li>
                                            <li class="vi is-active"><a href="/vi" class="language-link is-active">Tiếng Việt</a></li>
                                        </ul>
                                    </li>
                                </ul>
                                <div class="form-search">
                                    <input id="searchVal" type="text" placeholder="Enter your keywords" class="">
                                    <div class="search" id='searchIcon'>
                                        {{--<img src="/dfvn/themes/dfvn/images/icon-search.png" alt="icon">--}}
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M22 22L20 20" stroke="#ffffff" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.5 21C16.7467 21 21 16.7467 21 11.5C21 6.25329 16.7467 2 11.5 2C6.25329 2 2 6.25329 2 11.5C2 16.7467 6.25329 21 11.5 21Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </header>

            @yield('content')

            <img id="future-line" src="/dfvn/sites/default/files/future-line.jpg" alt="future-line">
            <footer class="site-footer">
                <div class="layout-container">
                    <footer id="footer">
                        <div class="scroll-to-top">Top
                            <img src="/dfvn/themes/dfvn/images/arrow-top.png" alt="top">
                        </div>
                        <div class="container-custom">
                            <div class="footer-column row p-0 ">
                                <div class="col-12 col-md-10 m-0">
                                    <nav role="navigation" aria-labelledby="block-dfvn-footer-menu" id="block-dfvn-footer" class="settings-tray-editable block block-menu navigation menu--footer">
                                        <div class="content">
                                            <ul class="clearfix">
                                                <li class="team-item">
                                                    <a href="">{{__('footer.who_we_are')}}</a>
                                                    <ul>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/who-we-are/about-us">{{__('footer.about_us')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/who-we-are/our-value">{{__('footer.our_value')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/who-we-are/our-people-and-leadership">{{__('footer.our_people_and_leadership')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/who-we-are/contact-us">{{__('footer.contact_us')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="team-item">
                                                    <a href="">{{__('footer.investment_solutions')}}</a>
                                                    <ul>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/overview">{{__('footer.fund_management')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-caf/overview">{{__('footer.dfvn_caf')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-fix/overview">{{__('footer.dfvn_fix')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/fund-management/dfvn-emf/overview">{{__('footer.dfvn_emf')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/managed-accounts/at-a-glance">{{__('footer.portfolio_management')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investment-solutions/investment-consulting/at-a-glance">{{__('footer.at_a_glance')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="team-item">
                                                    <a href="">{{__('footer.investment_knowledge')}}</a>
                                                    <ul>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/learning-to-invest/open-ended-fund-basics">{{__('footer.knowledge_open_end_funds')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/learning-to-invest/financial-basics">{{__('footer.personal_finance_knowledge')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/learning-to-invest/tools-of-calculator">{{__('footer.calculation_tool')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/learning-to-invest/glossary-of-terms">{{__('footer.terminology')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="team-item">
                                                    <a href="">{{__('footer.investor_relations')}}</a>
                                                    <ul>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investor-relations/information-disclosure/dfvn">{{__('footer.information_disclosure')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investor-relations/investment-consulting">{{__('footer.register_acc')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investor-relations/news">{{__('footer.news')}}</a>
                                                        </li>
                                                        <li class="team-item">
                                                            <a href="{{ $lang }}/investor-relations/frequent-asked-questions">{{__('footer.faq')}}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li class="team-item">
                                                    <a href="{{ $lang }}/form-literature">{{__('footer.form')}}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="site-footer__bottom">
                                <div class="footer-end" style="text-align: center">
                                    <nav role="navigation" aria-labelledby="block-dfvn-bottomfooter-menu" id="block-dfvn-bottomfooter" class="settings-tray-editable block block-menu navigation menu--bottom-footer">
                                        <div class="content">
                                            <ul class="clearfix">
                                                <li class="dfvn--bottom-footer-item">
                                                    <a href="{{ $lang }}/terms-of-use">Terms of Use</a>
                                                </li>
                                                <li class="dfvn--bottom-footer-item">
                                                    <a href="{{ $lang }}/disclaimers">Disclaimers</a>
                                                </li>
                                                <li class="dfvn--bottom-footer-item">
                                                    <a href="{{ $lang }}/sitemap">Sitemap</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                    <div id="block-dfvn-copyright" class="settings-tray-editable block block-block-content">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <p>{{__('footer.name_company')}}</p>
                                                    <p>{{__('footer.address_company')}}</p>
                                                    <p>{{__('footer.tax_code')}}</p>
                                                    <p>{{__('footer.person_in_charge')}}</p>
                                                    <p class="copyright"><span>Copyright 2019 </span>© Daiichi Life Vietnam Fund Management Company. <span>All rights reserved.</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </footer>
                </div>
            </footer>
            <script src="/dfvn/core/assets/vendor/domready/ready.min.js?v=1.0.8"></script>
            <script src="/dfvn/core/assets/vendor/jquery/jquery.min.js?v=3.6.0"></script>
            <script src="/dfvn/themes/dfvn/js/home.js?v=1.0"></script>
            <script src="/dfvn/themes/dfvn/js/main.js?v=1.0"></script>
            @if (str_replace('_', '-', app()->getLocale()) == 'vi')
            <script src="/dfvn/sites/default/files/languages/vi_3o5tufJVdh-lyBd6YjN0hSB9d-YWrok5fG4a3rRVNUw.js?v=1.0"></script>
            @endif
            <script src="/dfvn/core/misc/drupal.js?v=8.7.10"></script>
            <script src="/dfvn/core/misc/drupal.init.js?v=8.7.10"></script>
            <script src="/dfvn/themes/dfvn/js/search-result.js?v=1.0"></script>
            <script src="/dfvn/modules/floating_menu/js/floating_menu.js?v=1.0"></script>
            @yield('js')
            @vite([
                'resources/frontend/js/main-dfvn-script.js',
            ])
        </div>
    </div>
</body>

<div id="formData" data-action="{{route("api.setting.layout")}}"></div>
<div class="modal fade" id="modalVideo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">

            </div>
        </div>
    </div>
</div>
</html>
