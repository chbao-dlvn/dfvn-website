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
            <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="{{ __('trading-guide-fix.banner.image_alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('trading-guide-fix.banner.title') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('trading-guide-fix.home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('trading-guide-fix.investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('trading-guide-fix.fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('trading-guide-fix.dfvn_fix_fund') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment">{{ __('trading-guide-fix.investor_guide') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide">{{ __('trading-guide-fix.trading_guide') }}</a>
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
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="{{ __('trading-guide-fix.overview') }}">{{ __('trading-guide-fix.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="{{ __('trading-guide-fix.fund_performance') }}">{{ __('trading-guide-fix.fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('trading-guide-fix.trading_guide') }}">{{ __('trading-guide-fix.trading_guide_left') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('trading-guide-fix.account_opening') }}">{{ __('trading-guide-fix.account_opening') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="{{ __('trading-guide-fix.trading_certificate') }}" class="is-active">{{ __('trading-guide-fix.trading_certificate') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="{{ __('trading-guide-fix.sip_program') }}">{{ __('trading-guide-fix.sip_program') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="{{ __('trading-guide-fix.fund_documents') }}">{{ __('trading-guide-fix.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="{{ __('trading-guide-fix.fund_reports') }}">{{ __('trading-guide-fix.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>

                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-contentc3e2a6ca-70c2-42cc-8263-b1e2d497f827">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div>
                                                        <p><strong>{{ __('trading-guide-fix.investor_guide') }}</strong></p>
                                                    </div>
                                                    <p><strong>{{ __('trading-guide-fix.buy_order_1') }}</strong></p>
                                                    <img alt="CCQ" data-entity-type="file" data-entity-uuid="49350b0a-cd98-44d0-a58c-3c47770bcb65" height="266" src="/dfvn/sites/default/files/inline-images/Annotation%202019-10-21%20173420_0.png" width="781" class="align-center">
                                                    <p>{{ __('trading-guide-fix.buy_order_1.1_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.1_content') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.2_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.2_content') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_content_2') }}</p>
                                                    <table cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_table_1') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_2') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_3') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_4') }}</p>
                                                                </td>
                                                                <td>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_table_5') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_6') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_7') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_8') }}<br>
                                                                        {{ __('trading-guide-fix.buy_order_1.3_table_9') }}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_note') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.3_note_1') }}<br>
                                                       {{ __('trading-guide-fix.buy_order_1.3_note_3') }}</p>
                                                    <p>&nbsp;&nbsp;&nbsp; 1.4 Đặt lệnh mua CCQ</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_content_1') }}</p>
                                                    <img alt="CCQ" data-entity-type="file" data-entity-uuid="42441499-7bfc-45e8-93eb-773eb4c232a2" src="/dfvn/sites/default/files/inline-images/Annotation%202019-10-21%20180941.png" class="align-center">
                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_content_2') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_content_3') }}</p>
                                                    <table border="0" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_table_1') }}</p>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_table_2') }}</p>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_table_3') }}</p>
                                                                    <p>{{ __('trading-guide-fix.buy_order_1.4_table_4') }}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.5_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.5_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.buy_order_1.5_content_2') }}</p>
                                                    <p><strong>{{ __('trading-guide-fix.sell_order_2') }}</strong></p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.1_title') }}</p>
                                                    {!! __('trading-guide-fix.sell_order_2.1_content') !!}
                                                    <table border="0" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td>
                                                                    <p>{{ __('trading-guide-fix.sell_order_2.1_table_1') }}<br>
                                                                       {{ __('trading-guide-fix.sell_order_2.1_table_2') }}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_2') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_3') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_4') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_5') }}</p>
                                                    <p>{{ __('trading-guide-fix.sell_order_2.2_content_6') }}</p>
                                                    <p><strong>{{ __('trading-guide-fix.conversion_order_3') }}</strong></p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.1_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.1_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.1_content_2') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.1_content_3') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.1_content_4') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.2_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.2_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.3_title') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.3_content_1') }}</p>
                                                    <p>{{ __('trading-guide-fix.conversion_order_3.3_content_2') }}</p>
                                                    <table align="left" border="1" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr>
                                                                <td>{{ __('trading-guide-fix.conversion_order_3.3_table_1') }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp;</p>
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
