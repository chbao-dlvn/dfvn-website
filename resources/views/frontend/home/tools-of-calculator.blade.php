@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/riskassessment.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.column.css">
@endsection

@section('js')
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-10/banner-tool-calculator.jpg?itok=iakvvT7o',
 'imgAlt' => __('tools-of-calculator.image_alt'),
 'bannerTitle' =>  __('tools-of-calculator.banner_title'),
])
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="views-element-container block block-views block-views-blocktools-of-calculator-block-1">
                                            <div class="content">
                                                <div class="js-view-dom-id-1573384b4da64458497c83986330109e05d60925a392014e8fa11aaa8f17cf7f">
                                                    <ul class="blazy blazy--grid block-column block-count-6 medium-block-column-2 large-block-column-3" data-blazy="" id="blazy-views-tools-of-calculator-block-1-1">
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/2_0.png" width="1000" height="667" alt="{{__('tools-of-calculator.family_budget_title') }}" typeof="foaf:Image">
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/family-budget">{{__('tools-of-calculator.family_budget_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.family_budget_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/family-budget">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/1_0.png" width="1000" height="667" alt="{{__('tools-of-calculator.financial_strength_title') }}" typeof="foaf:Image">

                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/financial-strength">{{__('tools-of-calculator.financial_strength_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.financial_strength_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/financial-strength">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/3_0.png" width="1000" height="667" alt="{{__('tools-of-calculator.investment_value_title') }}" typeof="foaf:Image">

                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/investment-value">{{__('tools-of-calculator.investment_value_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.investment_value_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/investment-value">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/6_0.png" width="500" height="330" alt="{{__('tools-of-calculator.saving_goals_title') }}" typeof="foaf:Image">

                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/saving-goals">{{__('tools-of-calculator.saving_goals_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.saving_goals_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/saving-goals">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/4_0.jpg" width="509" height="339" alt="{{__('tools-of-calculator.risk_assessment_title') }}" typeof="foaf:Image">

                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/risk-assessment">{{__('tools-of-calculator.risk_assessment_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.risk_assessment_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/risk-assessment">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image-toc">
                                                                <div class="field-content"> <img src="/dfvn/sites/default/files/2019-10/5_0.jpg" width="998" height="666" alt="{{__('tools-of-calculator.open_ended_fund_interest_calculator_title') }}" typeof="foaf:Image">

                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc-title">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{__('tools-of-calculator.open_ended_fund_interest_calculator_title') }}</a></div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <p>{{__('tools-of-calculator.open_ended_fund_interest_calculator_content') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-field-button-toc">
                                                                <div class="field-content"><a href="{{$lang}}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{__('tools-of-calculator.btnReadMore') }}</a></div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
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
