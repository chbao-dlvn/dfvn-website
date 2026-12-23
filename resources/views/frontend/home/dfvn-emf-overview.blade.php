@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-fundmanagement/emf-performance.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-longbanner/longbanner.css" />
@endsection

@section('js')
@endsection

@section('content')
<div id="block-dfvnemfequitymanagementfundbannerheaderen" class="settings-tray-editable block block-block-content block-block-content22a4b3e7-834f-4853-a051-acd9de40c391 banner-emf-performance" data-drupal-settingstray="editable">
   <div class="banner banner-performance">
      <div class="long-banner">
         <div>  <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-member-fund.jpg?itok=tyoP-V8d" width="1920" height="897" alt="EMF Fund Performance banner" typeof="foaf:Image">
         </div>
      </div>
      <div>
         <div class="banner-body">
         <h1>{{ __('dfvn-emf-overview.title') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('dfvn-emf-overview.breadcrumb_home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('dfvn-emf-overview.breadcrumb_investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('dfvn-emf-overview.breadcrumb_fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/overview">{{ __('dfvn-emf-overview.breadcrumb_dfvn_emf') }}</a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            <div class="group-left memberfund">
                                <div class="block-region-left">
                                    <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--member-fund-">
                                        <div class="memberfund">
                                            <ul class="clearfix">
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/overview" class="is-active">{{ __('dfvn-emf-overview.menu_overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-performance">{{ __('dfvn-emf-overview.menu_fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-documents">{{ __('dfvn-emf-overview.menu_fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-emf/fund-reports">{{ __('dfvn-emf-overview.menu_fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content733e307e-b184-4113-9160-3eecc473fa84">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('dfvn-emf-overview.general_information') }}</h3>
                                                    </div>
                                                    <p style="margin-bottom:8px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:12.0pt">{{ __('dfvn-emf-overview.fund_structure') }}</span></span></span></span></p>
                                                    <p style="margin-bottom:8px; text-align:justify"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:12.0pt">{{ __('dfvn-emf-overview.investment_goal') }}</span></span></span></span></p>
                                                    <p style="margin-bottom:8px; text-align:justify"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif">{!! __('dfvn-emf-overview.fund_lifetime') !!}</span></span></span></p>
                                                    <table align="left" border="5" cellpadding="1" cellspacing="1">
                                                        <tbody style="font-size:16px">
                                                            <tr>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_fund_type') }}</td>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_member_fund') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_certificate_number') }}</td>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_certificate_date') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_vietnamese_name') }}</td>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_fund_name') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_duration') }}</td>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_lifetime') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp;&nbsp;{{ __('dfvn-emf-overview.table_capital') }}</td>
                                                                <td>&nbsp;&nbsp;{{ __('dfvn-emf-overview.table_capital_amount') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp;&nbsp;{{ __('dfvn-emf-overview.table_fund_management_company') }}</td>
                                                                <td>&nbsp;&nbsp;{{ __('dfvn-emf-overview.table_management_company') }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>&nbsp; {{ __('dfvn-emf-overview.table_depository_bank') }}</td>
                                                                <td>&nbsp;&nbsp;{{ __('dfvn-emf-overview.table_depository_bank_name') }}</td>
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
