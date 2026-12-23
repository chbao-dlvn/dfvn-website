@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
@endsection

@section('js')
@endsection

@section('content')
<div class="banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div>
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="DFVN FIXED INCOME FUND" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('sip-scheme-fix.banner.title') }}</h1>
            </div>
        </div>
    </div>
</div>

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            <div class="group-header">
                                <div class="block-region-header">
                                    <div class="block block-system block-system-breadcrumb-block">
                                        <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}">{{ __('sip-scheme-fix.breadcrumb_home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('sip-scheme-fix.breadcrumb_investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('sip-scheme-fix.breadcrumb_fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('sip-scheme-fix.breadcrumb_dfvn_fix') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme">{{ __('sip-scheme-fix.breadcrumb_sip_scheme') }}</a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            <div class="group-left memberfund">
                                <div class="block-region-left">
                                    <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--fund-management">
                                        <div class="fundmanagement">
                                            <ul class="clearfix">
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="{{ __('sip-scheme-fix.overview') }}">{{ __('sip-scheme-fix.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="{{ __('sip-scheme-fix.performance') }}">{{ __('sip-scheme-fix.performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('sip-scheme-fix.investment_guide') }}">{{ __('sip-scheme-fix.investment_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('sip-scheme-fix.account_profile') }}">{{ __('sip-scheme-fix.account_profile') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="{{ __('sip-scheme-fix.trading_guide') }}">{{ __('sip-scheme-fix.trading_guide') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="{{ __('sip-scheme-fix.sip_scheme') }}"class="is-active">{{ __('sip-scheme-fix.sip_scheme') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="{{ __('sip-scheme-fix.fund_documents') }}">{{ __('sip-scheme-fix.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="{{ __('sip-scheme-fix.fund_reports') }}">{{ __('sip-scheme-fix.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-contentac91b013-e0c4-4c84-9411-3c7b7fd7212c">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('sip-scheme-fix.question_title') }}</h3>
                                                    </div>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_1') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_1_content') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_2') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_2_content_1') }}</p>
                                                    <img alt="TietKiem" data-entity-type="file" data-entity-uuid="92167d28-4bde-43b9-81c1-b7bafdb14d32" src="/dfvn/sites/default/files/inline-images/TietKiem.png" class="align-center">
                                                    <p>{{ __('sip-scheme-fix.question_2_content_2') }}</p>
                                                    <img alt="ChiPhi" data-entity-type="file" data-entity-uuid="7660ccdd-ab3e-4772-83ed-dd1a9fc9a2f4" src="/dfvn/sites/default/files/inline-images/ChiPhi.png" class="align-center">
                                                    <p>{{ __('sip-scheme-fix.question_2_content_3') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3') }}</strong></span></p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_1') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_2') }}</p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_3') }}</p>
                                                    <p><u><strong>{{ __('sip-scheme-fix.question_3_content_4') }}</strong></u> {{ __('sip-scheme-fix.question_3_content_5') }}</p>
                                                    <table align="left" border="3" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-align-center" colspan="1" rowspan="2"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_1') }}</strong></td>
                                                                <td class="text-align-center" colspan="6" rowspan="1"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_2') }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_3') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_4') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_5') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_6') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_7') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd1_8') }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-align-center">10%</td>
                                                                <td class="text-align-right">77,43</td>
                                                                <td class="text-align-right">204,84</td>
                                                                <td class="text-align-right">414,47</td>
                                                                <td class="text-align-right">759,36</td>
                                                                <td class="text-align-right">1.326,83</td>
                                                                <td class="text-align-right">2.260,48</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-align-center">15%</td>
                                                                <td class="text-align-right">88,57</td>
                                                                <td class="text-align-right">275,21</td>
                                                                <td class="text-align-right">668,50</td>
                                                                <td class="text-align-right">1.497,23</td>
                                                                <td class="text-align-right">3.243,52</td>
                                                                <td class="text-align-right">6.923,27</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-align-center">20%</td>
                                                                <td class="text-align-right">101,75</td>
                                                                <td class="text-align-right">376,09</td>
                                                                <td class="text-align-right">1.115,69</td>
                                                                <td class="text-align-right">3.109,65</td>
                                                                <td class="text-align-right">8.485,28</td>
                                                                <td class="text-align-right">22.977,83</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp;</p>
                                                    <p><u><strong>{{ __('sip-scheme-fix.question_3_content_6') }}</strong></u> {{ __('sip-scheme-fix.question_3_content_7') }}</p>
                                                    <table align="left" border="5" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd2_1') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd2_2') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd2_3') }}<br>
                                                                        {{ __('sip-scheme-fix.question_3_content_table_vd2_4') }}</strong></td>
                                                                <td class="text-align-center"><strong>{{ __('sip-scheme-fix.question_3_content_table_vd2_5') }}<br>
                                                                        {{ __('sip-scheme-fix.question_3_content_table_vd2_6') }}</strong></td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_7') }}</td>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_8') }}</td>
                                                                <td class="text-align-right">1.000.000</td>
                                                                <td class="text-align-right">88.574.508</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_9') }}</td>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_10') }}</td>
                                                                <td class="text-align-right">5.000.000</td>
                                                                <td class="text-align-right">442.872.539</td>
                                                            </tr>
                                                            <tr>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_11') }}</td>
                                                                <td>{{ __('sip-scheme-fix.question_3_content_table_vd2_12') }}</td>
                                                                <td class="text-align-right">10.000.000</td>
                                                                <td class="text-align-right">885.745.078</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp;</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_8') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_9') }}</p>
                                                    <p><span><em>{{ __('sip-scheme-fix.question_3_content_10') }}</em></span></p>
                                                    <img alt="SÍP" data-entity-type="file" data-entity-uuid="6cd0c0cf-fd16-4bc8-87f6-efdb2f8b417c" height="351" src="/dfvn/sites/default/files/inline-images/SIP01_0.png" width="517" class="align-center">
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_11') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_12') }}</p>
                                                    <img alt="SIP2" data-entity-type="file" data-entity-uuid="e330f795-0005-4dbf-b9dc-a69b907a06e0" height="294" src="/dfvn/sites/default/files/inline-images/SIP02.png" width="481" class="align-center">
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_13') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_14') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_15') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_16') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_3_content_17') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_3_content_18') }}</p>
                                                    <p><strong>· </strong>{{ __('sip-scheme-fix.question_3_content_19') }} <strong><span>{{ __('sip-scheme-fix.question_3_content_20') }}</span></strong>.</p>
                                                    <p><strong>· </strong>{{ __('sip-scheme-fix.question_3_content_21') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4') }}</strong></span></p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4_content_1') }}</strong></span>{{ __('sip-scheme-fix.question_4_content_2') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4_content_3') }}</strong></span>{{ __('sip-scheme-fix.question_4_content_4') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4_content_5') }}</strong></span>{{ __('sip-scheme-fix.question_4_content_6') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4_content_7') }}</strong></span>{{ __('sip-scheme-fix.question_4_content_8') }}</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_4_content_9') }}</strong></span>{{ __('sip-scheme-fix.question_4_content_10') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p><span><strong>{{ __('sip-scheme-fix.question_5') }}</strong></span></p>
                                                    <p>{{ __('sip-scheme-fix.question_5_content') }} <strong>(84-28) 3810 0888 - Ext: 5555.</strong></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="group-footer">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
