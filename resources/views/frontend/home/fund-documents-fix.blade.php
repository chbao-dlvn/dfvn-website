@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-fundmanagement/caf-fund-reports.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
@endsection

@section('js')
<script src="/dfvn/themes/dfvn/js/fund-documents.js"></script>
@endsection

@section('content')
<div class="banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div>
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="{{ __('fund-documents-fix.banner_image_alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('fund-documents-fix.fund_title') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('fund-documents-fix.breadcrumb_home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('fund-documents-fix.breadcrumb_investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('fund-documents-fix.breadcrumb_fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('fund-documents-fix.breadcrumb_dfvn_fix') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents">{{ __('fund-documents-fix.breadcrumb_fund_documents') }}</a>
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
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="{{ __('fund-documents-fix.overview') }}">{{ __('fund-documents-fix.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="{{ __('fund-documents-fix.fund_performance') }}" >{{ __('fund-documents-fix.fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('fund-documents-fix.investor_guide') }}" >{{ __('fund-documents-fix.investor_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('fund-documents-fix.account_opening') }}" >{{ __('fund-documents-fix.account_opening') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="{{ __('fund-documents-fix.fund_certificate_trading') }}" >{{ __('fund-documents-fix.fund_certificate_trading') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="{{ __('fund-documents-fix.sip_scheme') }}" >{{ __('fund-documents-fix.sip_scheme') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="{{ __('fund-documents-fix.fund_documents') }}" class="is-active">{{ __('fund-documents-fix.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="{{ __('fund-documents-fix.fund_reports') }}" >{{ __('fund-documents-fix.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="views-element-container block block-views block-views-blockcaf-fund-reports-block-1">
                                        <h2>{{ __('fund-documents-fix.fund_document_title') }}</h2>
                                        <div class="caf-fund-reports">
                                            <div id="datatable_wrapper" class="dataTables_wrapper no-footer">
                                                <div id="datatable_filter" class="dataTables_filter">
                                                    <label>{{ __('fund-documents-caf.search_label') }}
                                                        <input id="edit-field-fund-document-text" type="search" class="input-forcus" placeholder="{{ __('fund-documents-caf.search_placeholder') }}" aria-controls="datatable" value="{{ $search }}">
                                                        <button type="button" class="filter-btn"></button>
                                                    </label>
                                                </div>
                                                @if ($listFundDocument->isEmpty())
                                                <div class="fund-not-content" style="padding-top: 10px;">{{ __('fund-documents-caf.empty_fund_document') }}</div>
                                                @else
                                                <table id="datatable" class="display cols-3 dataTable no-footer" role="grid">
                                                    <thead class="accordion show">
                                                        <tr role="row">
                                                            <th id="view-field-dfvnfix-document-name-table-column" class="views-field views-field-field-fund-reports-name sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="Fund Documents">{{ __('fund-documents-fix.fund_document_title') }}</th>
                                                            <th class="views-align-center views-field views-field-field-fund-reports-published-dat views-align-center sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                            <th class="views-align-right views-field views-field-field-fund-reports-file views-align-right sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="datatable_accordion" class="collapse show">
                                                        @foreach ($listFundDocument as $key => $item)
                                                        <tr role="row" class="{{ $key % 2 === 0 ? 'even' : 'odd' }}">
                                                            <td headers="view-field-dfvnfix-document-name-table-column" class="views-field views-field-field-dfvnfix-document-name">{{$item->name}}</td>
                                                            <td class="views-field views-field-field-fund-reports-published-dat views-align-center">{{ date('d/m/Y', strtotime($item->document_date)) }}</td>
                                                            <td class="views-field views-field-field-fund-reports-file views-align-right"><a href="{{ json_decode($item->document_uri, true)[0] ?? '' }}"><span>Tải Xuống</span></a></td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                            <div class="custom-pagination">
                                                {{ $listFundDocument->appends(['search' =>  $search])->links('pagination::bootstrap-4') }}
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
