@extends('layouts.app_dfvn_new')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company')
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL') . $page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
    <link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css" />
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/informationdisclosure.css" />
    <style>
        table#fixTable {
            border-collapse: collapse;
        }
        table#fixTable, table#fixTable tr td {
            border: 1px solid #9a9a9a24!important;
        }
        table#fixTable tr:nth-child(even) {
        background-color: #E6F4FF!important;
        }
        table#fixTable tr td * {
            font-family: "Roboto" !important;
        }
    </style>
@endsection

@section('js')
@endsection

@section('content')
<div id="block-fundmanagementdfvnfixbanner" class="settings-tray-editable block block-block-content block-block-content42c90cea-5618-42d0-900e-f570def96618" data-drupal-settingstray="editable">
    <div class="content">
        <div class="long-banner">
            <div>
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="{{ __('dfvn-fix-overview.banner_image_alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-manageaccount">
                <h1>{{ __('dfvn-fix-overview.banner_title') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('dfvn-fix-overview.breadcrumb_home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('dfvn-fix-overview.breadcrumb_investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('dfvn-fix-overview.breadcrumb_fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('dfvn-fix-overview.breadcrumb_dfvn_fix') }}</a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            <div class="group-left memberfund">
                                <div class="block-region-left">
                                    <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--dfvn-fixed-income-fund">
                                        <div class="content">
                                            <ul class="clearfix">
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="{{ __('dfvn-fix-overview.overview') }}" class="is-active">{{ __('dfvn-fix-overview.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="{{ __('dfvn-fix-overview.fund_performance') }}">{{ __('dfvn-fix-overview.fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('dfvn-fix-overview.investor_guide') }}">{{ __('dfvn-fix-overview.investor_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('dfvn-fix-overview.account_opening') }}">{{ __('dfvn-fix-overview.account_opening') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="{{ __('dfvn-fix-overview.trading_guide') }}">{{ __('dfvn-fix-overview.trading_guide') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="{{ __('dfvn-fix-overview.sip_scheme') }}">{{ __('dfvn-fix-overview.sip_scheme') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="{{ __('dfvn-fix-overview.fund_documents') }}">{{ __('dfvn-fix-overview.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="{{ __('dfvn-fix-overview.fund_reports') }}">{{ __('dfvn-fix-overview.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content38fbf529-2ea3-47b2-aca9-37416d602c02">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <p class="text-align-justify" style="margin-bottom: 11px;"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:13.5pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.table_title') }}</span></span></b></span></span></span></sub></p>
                                                    <table id="fixTable" align="left" border="2" cellpadding="5" cellspacing="1">
                                                        <tbody>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.fund_type') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.open_fund') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.founding_date') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.founding_date_value') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.operating_period') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.no_time_limit') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:34.5pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:34.5pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.asset_allocation') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:34.5pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.fixed_income_assets') }}<br>
                                                                                                {{ __('dfvn-fix-overview.stocks_and_other_assets') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.management_fee') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.management_fee_value') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:30.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.investment_method') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{!! __('dfvn-fix-overview.investment_program') !!}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.trading_frequency') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.trading_day') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.order_closing_time') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.closing_time') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span lang="VI" style="font-size:12.0pt" xml:lang="VI"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.buy_order_min') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.buy_order_value') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:11.2pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:11.2pt" width="35%">
                                                                    <p class="text-align-justify">&nbsp;</p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 340px; padding: 3.75pt; height: 11.2pt;" width="27%">
                                                                    <p class="text-align-justify">&nbsp;</p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 252px; padding: 3.75pt; height: 11.2pt;" width="21%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.fee_investment_program') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td style="border:solid windowtext 1.0pt; width:15.1%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:11.2pt" width="15%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.sip_program') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.buy_fee') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 340px; padding: 3.75pt; height: 15.0pt;" width="27%">
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 252px; padding: 3.75pt; height: 15.0pt;" width="21%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.buy_fee_value') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border:solid windowtext 1.0pt; width:15.1%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="15%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.buy_fee_value') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:13.9pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:13.9pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.fee_sale') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 340px; padding: 3.75pt; height: 13.9pt;" width="27%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.less_than_3_months') }}<br>{{ __('dfvn-fix-overview.from_3_months') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 252px; padding: 3.75pt; height: 13.9pt;" width="21%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.rate_0_5') }}<br>{{ __('dfvn-fix-overview.rate_0') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border:solid windowtext 1.0pt; width:15.1%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:13.9pt" width="15%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.rate_0_5') }}</span></span></span></span></span></sub></p>
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.rate_0') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.conversion_order') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 340px; padding: 3.75pt; height: 15pt;" width="27%">
                                                                    <p class="text-align-justify">&nbsp;</p>
                                                                </td>
                                                                <td style="border: 1pt solid windowtext; width: 340px; padding: 3.75pt; height: 15pt;" width="27%"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.rate_0_3') }}</span></span></span></span></span></sub></td>
                                                                <td colspan="2" style="border: 1pt solid windowtext; width: 442px; padding: 3.75pt; height: 15pt;" width="36%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.rate_0') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:25.5pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:25.5pt" width="35%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.investment_target') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:25.5pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.fund_target_description') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:30.75pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.75pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.investment_strategy') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.75pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.investment_strategy_description') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.risk_appetite') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.low_medium') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:30.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub>
                                                                            <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.customer_target') }}</span></font>
                                                                        </sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:30.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.investment_orientation') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.transaction_confirmation') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.transaction_period') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.payment_term') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.payment_period') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.dividend_policy') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.annual_decision') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:25.5pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:25.5pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.bank_custody') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:25.5pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.hsbc_bank') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.transfer_agent') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify">
                                                                        <font face="Times New Roman, serif"><span style="font-size: 16px;">{{ __('dfvn-fix-overview.vsd_custody') }}</span></font>
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.distributor_agent') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.distributor_names') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>

                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.company_audit') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.pwc') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.fund_representative_board') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{!! __('dfvn-fix-overview.board_members') !!}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                            <tr style="height:15.0pt">
                                                                <td style="border:solid windowtext 1.0pt; width:35.12%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="35%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{{ __('dfvn-fix-overview.fund_management_board') }}</span></span></span></span></span></sub></p>
                                                                </td>
                                                                <td colspan="3" style="border:solid windowtext 1.0pt; width:64.42%; padding:3.75pt 3.75pt 3.75pt 3.75pt; height:15.0pt" width="64%">
                                                                    <p class="text-align-justify"><sub><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Calibri,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Times New Roman&quot;,serif">{!! __('dfvn-fix-overview.management_board_members') !!}</span></span></span></span></span></sub></p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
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
