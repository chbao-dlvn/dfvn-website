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
<div id="block-dfvnperformanceheaderbannertopen" class="settings-tray-editable block block-block-content block-block-contentcc89a441-2c95-4677-91b3-6c6e90048945 banner-caf-performance" data-drupal-settingstray="editable">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div> <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-08/bannermanage.png?itok=OnUClDLD" width="1920" height="897" alt="{{ __('dfvn-caf-overview.banner_alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('dfvn-caf-overview.title') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('dfvn-caf-overview.home') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('dfvn-caf-overview.investment_solutions') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('dfvn-caf-overview.fund_management') }} </a>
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
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview" title="{{ __('dfvn-caf-overview.menu_overview') }}" class="is-active">{{ __('dfvn-caf-overview.menu_overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-performance" title="{{ __('dfvn-caf-overview.menu_performance') }}">{{ __('dfvn-caf-overview.menu_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('dfvn-caf-overview.menu_investor_guide') }}">{{ __('dfvn-caf-overview.menu_investor_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('dfvn-caf-overview.menu_investor_guide_normal_investment') }}">{{ __('dfvn-caf-overview.menu_investor_guide_normal_investment') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide" title="{{ __('dfvn-caf-overview.menu_investor_guide_trading_guide') }}">{{ __('dfvn-caf-overview.menu_investor_guide_trading_guide') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme" title="{{ __('dfvn-caf-overview.menu_sip_scheme') }}">{{ __('dfvn-caf-overview.menu_sip_scheme') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents" title="{{ __('dfvn-caf-overview.menu_fund_documents') }}">{{ __('dfvn-caf-overview.menu_fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-reports" title="{{ __('dfvn-caf-overview.menu_fund_reports') }}">{{ __('dfvn-caf-overview.menu_fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content92d50c1d-5bab-4ccf-806c-e220d31d5bd0">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('dfvn-caf-overview.content_title') }}</h3>
                                                    </div>
                                                    <table align="left" border="1" cellpadding="5" cellspacing="1" style="border: 1px solid #9a9a9a24 !important;">
                                                        <tbody>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.fund_type') }}<span style="mso-spacerun:yes">&nbsp;</span>
                                                                    </span>
                                                                </td>
                                                                <td class="xl71" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.open_fund') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.establishment_date') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl80" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.establishment_date_value') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none;width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.operating_period') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.no_expiry') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="46" style="mso-height-source:userset;height:34.5pt">
                                                                <td class="xl79" height="46" style="height: 34.5pt; border-top: none; width: 200pt; background-color: #E6F4FF;" width="267">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.asset_allocation') }}<span style="mso-spacerun:yes">&nbsp;</span>
                                                                    </span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #E6F4FF;" width="582">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.stock_percentage') }}<br>
                                                                        {{ __('dfvn-caf-overview.short_term_deposit_percentage') }}<span style="mso-spacerun:yes">&nbsp;</span>
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.management_fee') }}</span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.management_fee_value') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="40" style="mso-height-source:userset;height:30.0pt">
                                                                <td class="xl79" height="40" style="height: 30pt; border-top: none; width: 200pt; background-color: #E6F4FF;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.investment_method') }}</span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #E6F4FF;" width="582">
                                                                    {{ __('dfvn-caf-overview.investment_method_value') }}<br>
                                                                    {{ __('dfvn-caf-overview.investment_method_value_2') }}
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none;width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.transaction_frequency') }}</span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.transaction_frequency_value') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.order_closing_time') }}</span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.order_closing_time_value') }}</span>
                                                                </td>
                                                            </tr>

                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.min_order_purchase') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.min_order_purchase_value') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="64" style="height:48.0pt">
                                                                <td class="xl70" height="64" style="height:48.0pt;border-top:none; width:200pt;background-color: #E6F4FF;" width="267"></td>
                                                                <td class="xl71" style="border-top:none;border-left:none;width:389pt;background-color: #E6F4FF;" width="518"></td>
                                                                <td class="xl71" style="border-top:none;border-left:none;height: 11.2pt;background-color: #E6F4FF;;" width="64">
                                                                    {{ __('dfvn-caf-overview.investment_standard') }}
                                                                </td>
                                                                <td class="xl71" style="border-top:none;border-left:none;width:80pt;background-color: #E6F4FF;" width="64">
                                                                    {{ __('dfvn-caf-overview.investment_sip') }}
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.purchase_fee_sip_flexible') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl71" style="border-top:none;border-left:none;width:389pt" width="518"></td>
                                                                <td class="xl71" style="border-top:none;border-left:none;width:80pt" width="64">
                                                                    {{ __('dfvn-caf-overview.purchase_fee_value') }}
                                                                </td>
                                                                <td class="xl71" style="border-top:none;border-left:none;width:80pt" width="64">
                                                                    {{ __('dfvn-caf-overview.purchase_fee_sip_value') }}
                                                                </td>
                                                            </tr>
                                                            <tr height="69" style="height:51.75pt">
                                                                <td class="xl72" height="69" style="height: 51.75pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.sale_fee_sip_flexible') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl72" style="border-top: none; border-left: none; width: 389pt; background-color: #e6f4ff;" width="518">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.sale_fee_180_days') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_180_365_days') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_365_545_days') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_545_days') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl74" style="border-top: none; border-left: none; width: 80pt; background-color: #e6f4ff;" width="64">
                                                                    {{ __('dfvn-caf-overview.sale_fee_180_days_value') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_180_365_days_value') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_365_545_days_value') }}
                                                                        <br>
                                                                        {{ __('dfvn-caf-overview.sale_fee_545_days_value') }}
                                                                </td>
                                                                <td class="xl74" style="border-top: none; border-left: none; width: 80pt; background-color: #e6f4ff;" width="64">
                                                                    {{ __('dfvn-caf-overview.sale_fee_180_days_sip_value') }}
                                                                    <br>
                                                                    {{ __('dfvn-caf-overview.sale_fee_180_365_days_sip_value') }}
                                                                    <br>
                                                                    {{ __('dfvn-caf-overview.sale_fee_365_545_days_sip_value') }}
                                                                    <br>
                                                                    {{ __('dfvn-caf-overview.sale_fee_545_days_sip_value') }}
                                                                </td>
                                                            </tr>
                                                            <tr height="34" style="height:25.5pt">
                                                                <td class="xl86" height="34" style="height:25.5pt;border-top:none; width:200pt" width="267">
                                                                    {{ __('dfvn-caf-overview.conversion_fee_sip_flexible') }}
                                                                </td>
                                                                <td class="xl86" style="border-top:none;border-left:none;width:389pt" width="518">&nbsp;</td>
                                                                <td class="xl76" style="border-top:none;border-left:none;width:80pt" width="64">
                                                                    {{ __('dfvn-caf-overview.conversion_fee_value') }}
                                                                </td>
                                                                <td class="xl76" style="border-top:none;border-left:none;width:80pt" width="64">
                                                                    {{ __('dfvn-caf-overview.conversion_fee_sip_value') }}
                                                                </td>
                                                            </tr>

                                                            <tr height="34" style="mso-height-source:userset;height:25.5pt">
                                                                <td class="xl79" height="34" style="height: 25.5pt; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.investment_goals') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.investment_goal_description') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="41" style="mso-height-source:userset;height:30.75pt">
                                                                <td class="xl70" height="41" style="height:30.75pt;border-top:none;width:200pt" width="267">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family:&quot;Roboto&quot;" xml:lang="VI">
                                                                        {{ __('dfvn-caf-overview.investment_strategy') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.investment_strategy_description') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.risk_appetite') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.risk_appetite_description') }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr height="40" style="mso-height-source:userset;height:30.0pt">
                                                                <td class="xl70" height="40" style="height:30.0pt;border-top:none;width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.target_audience') }}
                                                                    </span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">
                                                                        {{ __('dfvn-caf-overview.target_audience_description') }}
                                                                    </span>
                                                                </td>
                                                            </tr>

                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.confirm_transaction') }}</span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.transaction_period') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.payment_deadline') }}</span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.payment_period') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span lang="VI" style="mso-ansi-language:VI;mso-fareast-font-family: &quot;Roboto&quot;" xml:lang="VI">{{ __('dfvn-caf-overview.dividend_policy') }}</span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.dividend_decision') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl70" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.custody_bank') }}</span>
                                                                </td>
                                                                <td class="xl81" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.custody_bank_name') }}</span>
                                                                </td>
                                                            </tr>

                                                            <tr height="20" style="height:15.0pt">
                                                                <td class="xl79" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.agency_transfer') }}</span>
                                                                </td>
                                                                <td class="xl83" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.central_depository') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt;mso-yfti-irow:5">
                                                                <td class="xl68" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.distributor') }}</span>
                                                                </td>
                                                                <td class="xl68" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.distributor_companies') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt;mso-yfti-irow:6">
                                                                <td class="xl65" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.audit_company') }}<span style="mso-spacerun:yes">&nbsp;</span></span>
                                                                </td>
                                                                <td class="xl66" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.audit_company_name') }}</span>
                                                                </td>
                                                            </tr>
                                                            <tr height="20" style="height:15.0pt;mso-yfti-irow:5">
                                                                <td class="xl68" height="20" style="height:15.0pt;border-top:none; width:200pt" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.fund_representative') }}</span>
                                                                </td>
                                                                <td class="xl68" colspan="3" style="border-left:none;width:437pt" width="582">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{!! __('dfvn-caf-overview.fund_representative_members') !!}</span>
                                                                </td>
                                                            </tr>

                                                            <tr height="20" style="height:15.0pt;mso-yfti-irow:6">
                                                                <td class="xl65" height="20" style="height: 15pt; border-top: none; width: 200pt; background-color: #e6f4ff;" width="267">
                                                                    <span style="mso-fareast-font-family:&quot;Roboto&quot;">{{ __('dfvn-caf-overview.board_of_directors') }}</span>
                                                                </td>
                                                                <td class="xl66" colspan="3" style="border-left: none; width: 437pt; background-color: #e6f4ff;" width="582">
                                                                    - {!! __('dfvn-caf-overview.person_1') !!}<br>
                                                                    - {!! __('dfvn-caf-overview.person_2') !!}
                                                                </td>
                                                            </tr>
                                                            <tr height="0" style="display:none">
                                                                <td style="width:200pt" width="267">&nbsp;</td>
                                                                <td style="width:389pt" width="518">&nbsp;</td>
                                                                <td style="width:48pt" width="64">&nbsp;</td>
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
