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
<script src="/dfvn/themes/dfvn/js/fund-documents-caf.js"></script>
@endsection

@section('content')
<div class="banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div>
            <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-08/bannermanage.png?itok=OnUClDLD" width="1920" height="897" alt="{{ __('fund-documents-caf.banner_alt_text') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('fund-documents-caf.title') }}</h1>
            </div>
        </div>
    </div>
</div>

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div class="caf-fund-reports-page">
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                                <div class="group-header">
                                    <div class="block-region-header">
                                        <div class="block block-system block-system-breadcrumb-block">
                                            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}">{{ __('fund-documents-caf.breadcrumb_home') }} </a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('fund-documents-caf.breadcrumb_investment_solutions') }} </a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('fund-documents-caf.breadcrumb_fund_management') }} </a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('fund-documents-caf.breadcrumb_dfvn_caf') }} </a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents">{{ __('fund-documents-caf.breadcrumb_fund_documents') }} </a>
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
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview" title="{{ __('fund-documents-caf.overview') }}">{{ __('fund-documents-caf.overview') }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-performance" title="{{ __('fund-documents-caf.fund_performance') }}">{{ __('fund-documents-caf.fund_performance') }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('fund-documents-caf.investor_guide') }}">{{ __('fund-documents-caf.investor_guide') }}</a>
                                                        <ul>
                                                            <li>
                                                                <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('fund-documents-caf.normal_investment') }}">{{ __('fund-documents-caf.account_opening') }}</a>
                                                            </li>
                                                            <li>
                                                                <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide" title="{{ __('fund-documents-caf.fund_certificate_trading') }}">{{ __('fund-documents-caf.fund_certificate_trading') }}</a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme" title="{{ __('fund-documents-caf.sip_scheme') }}">{{ __('fund-documents-caf.sip_scheme') }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents" title="{{ __('fund-documents-caf.fund_documents') }}" class="is-active">{{ __('fund-documents-caf.fund_documents') }}</a>
                                                    </li>
                                                    <li>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-reports" title="{{ __('fund-documents-caf.fund_reports') }}">{{ __('fund-documents-caf.fund_reports') }}</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </nav>
                                    </div>
                                </div>
                                <div class="group-middle fundmanagement-content">
                                    <div class="block-region-middle">
                                        <div class="views-element-container block block-views block-views-blockcaf-fund-reports-block-1">
                                            <h2>{{ __('fund-documents-caf.fund_document_title') }}</h2>
                                            <div class="caf-fund-reports">
                                                <form class="views-exposed-form bef-exposed-form" data-bef-auto-submit-full-form="" data-drupal-selector="views-exposed-form-caf-fund-documents-block-1" action="/investment-solutions/fund-management/dfvn-caf/fund-documents" method="get" id="views-exposed-form-caf-fund-documents-block-1" accept-charset="UTF-8">
                                                    <div class="js-form-item form-item js-form-type-select form-item-field-fund-reports-year js-form-item-field-fund-reports-year">
                                                        <label for="edit-field-caf-fund-document-year">{{ __('fund-documents-caf.year_label') }}</label>
                                                        <select data-drupal-selector="edit-field-caf-fund-document-year" id="edit-field-caf-fund-document-year" name="field_caf_fund_document_year" class="form-select input-forcus">
                                                            <option value="All" @if($year == 'All') selected @endif>{{ __('fund-documents-caf.select_all') }}</option>
                                                            <option value="2030" @if($year==2030) selected @endif>2030</option>
                                                            <option value="2029" @if($year==2029) selected @endif>2029</option>
                                                            <option value="2028" @if($year==2028) selected @endif>2028</option>
                                                            <option value="2027" @if($year==2027) selected @endif>2027</option>
                                                            <option value="2026" @if($year==2026) selected @endif>2026</option>
                                                            <option value="2025" @if($year==2025) selected @endif>2025</option>
                                                            <option value="2024" @if($year==2024) selected @endif>2024</option>
                                                            <option value="2023" @if($year==2023) selected @endif>2023</option>
                                                            <option value="2022" @if($year==2022) selected @endif>2022</option>
                                                            <option value="2021" @if($year==2021) selected @endif>2021</option>
                                                            <option value="2020" @if($year==2020) selected @endif>2020</option>
                                                            <option value="2019" @if($year==2019) selected @endif>2019</option>
                                                            <option value="2018" @if($year==2018) selected @endif>2018</option>
                                                            <option value="2017" @if($year==2017) selected @endif>2017</option>
                                                            <option value="2016" @if($year==2016) selected @endif>2016</option>
                                                            <option value="2015" @if($year==2015) selected @endif>2015</option>
                                                            <option value="2014" @if($year==2014) selected @endif>2014</option>
                                                        </select>
                                                    </div>
                                                </form>
                                                <div id="datatable_wrapper" class="dataTables_wrapper no-footer">
                                                    <div id="datatable_filter" class="dataTables_filter">
                                                        <label>{{ __('fund-documents-caf.search_label') }}
                                                            <input id="edit-field-caf-fund-document-text" type="search" class="input-forcus" placeholder="{{ __('fund-documents-caf.search_placeholder') }}" aria-controls="datatable" value="{{ $search }}">
                                                            <button type="button"  class="filter-btn"></button>
                                                        </label>
                                                    </div>
                                                    @if ($listFundDocument->isEmpty())
                                                    <div class="fund-not-content" style="padding-top: 10px;">{{ __('fund-documents-caf.empty_fund_document') }}</div>
                                                    @else
                                                    <table id="datatable" class="display cols-3 dataTable no-footer" role="grid">
                                                        <thead class="accordion show">
                                                            <tr role="row">
                                                                <th id="view-field-caf-fund-document-name-table-column" class="views-field views-field-field-fund-reports-name sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="Tài Liệu Quỹ">{{ __('fund-documents-caf.fund_document_title') }}</th>
                                                                <th class="views-align-center views-field views-field-field-fund-reports-published-dat views-align-center sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                                <th class="views-align-right views-field views-field-field-fund-reports-file views-align-right sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="datatable_accordion" class="collapse show">
                                                            @foreach ($listFundDocument as $key => $item)
                                                            <tr role="row" class="{{ $key % 2 === 0 ? 'even' : 'odd' }}">
                                                                <td headers="view-field-caf-fund-document-name-table-column" class="views-field views-field-field-fund-reports-name">{{$item->name}}</td>
                                                                <td class="views-field views-field-field-fund-reports-published-dat views-align-center">{{ date('d/m/Y', strtotime($item->document_date)) }}</td>
                                                                <td class="views-field views-field-field-fund-reports-file views-align-right"><a href="{{ json_decode($item->document_uri, true)[0] ?? '' }}"><span>Tải Xuống</span></a></td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    @endif
                                                </div>

                                                <div class="custom-pagination">
                                                    {{ $listFundDocument->appends(['search' =>  $search, 'year' => $year])->links('pagination::bootstrap-4') }}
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
