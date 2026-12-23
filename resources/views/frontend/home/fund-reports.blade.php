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
<script src="/dfvn/themes/dfvn/js/fund-reports.js"></script>
@endsection

@section('content')
@include('layouts/common/fund-management/dfvn-banner')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div class="caf-fund-reports-page">
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                                @include('layouts/common/fund-management/dfvn-breadcrumb')
                                @include('layouts/common/fund-management/dfvn-menu-left')
                                <div class="group-middle fundmanagement-content">
                                    <div class="block-region-middle">
                                        <div class="views-element-container block block-views block-views-blockcaf-fund-reports-block-1">
                                            <h2>{{ __('fund-reports.fund_report_title') }}</h2>
                                            <div class="caf-fund-reports">
                                                <form class="views-exposed-form bef-exposed-form" action="/investment-solutions/fund-management/dfvn-caf/fund-reports" method="get" id="views-exposed-form-caf-fund-reports-block-1" accept-charset="UTF-8">
                                                    <div class="js-form-item form-item js-form-type-select form-item-field-fund-reports-category js-form-item-field-fund-reports-category">
                                                        <label for="edit-field-fund-reports-category">{{ __('fund-reports.form_label_report_type') }}</label>
                                                        <select data-drupal-selector="edit-field-fund-reports-category" id="edit-field-fund-reports-category" name="field_fund_reports_category" class="form-select input-forcus">
                                                            <option value="All" @if($cate == 'All') selected @endif>{{ __('fund-reports.option_all') }}</option>
                                                            <option value="1" @if($cate == '1') selected @endif>{{ __('fund-reports.option_weekly_report') }}</option>
                                                            <option value="2" @if($cate == '2') selected @endif>{{ __('fund-reports.option_fund_info_report') }}</option>
                                                            <option value="3" @if($cate == '3') selected @endif>{{ __('fund-reports.option_monthly_report') }}</option>
                                                            <option value="4" @if($cate == '4') selected @endif>{{ __('fund-reports.option_financial_report') }}</option>
                                                            <option value="5" @if($cate == '5') selected @endif>{{ __('fund-reports.option_regular_report') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="js-form-item form-item js-form-type-select form-item-field-fund-reports-year js-form-item-field-fund-reports-year">
                                                        <label for="edit-field-fund-reports-year">{{ __('fund-reports.year_label') }}</label>
                                                        <select data-drupal-selector="edit-field-fund-reports-year" id="edit-field-fund-reports-year" name="field_fund_reports_year" class="form-select input-forcus">
                                                            <option value="All" @if($year == 'All') selected @endif>{{ __('fund-reports.option_all') }}</option>
                                                            <option value="2017" @if($year == '2017') selected @endif>2017</option>
                                                            <option value="2018" @if($year == '2018') selected @endif>2018</option>
                                                            <option value="2019" @if($year == '2019') selected @endif>2019</option>
                                                        </select>
                                                    </div>
                                                </form>
                                                <div id="datatable_wrapper" class="dataTables_wrapper no-footer">
                                                    <div id="datatable_filter" class="dataTables_filter">
                                                        <label>{{ __('fund-reports.search_label') }}
                                                            <input id = "edit-field-fund-reports-text" value="{{ $search }}" type="search" class="input-forcus" placeholder="{{ __('fund-reports.search_label') }}" aria-controls="datatable">
                                                            <button type="button"  class="filter-btn input-forcus"></button>
                                                        </label>
                                                    </div>
                                                    @if ($data->isEmpty())
                                                    <div class="fund-not-content" style="padding-top: 10px;">{{ __('fund-reports.no_data_report') }}</div>
                                                    @else
                                                    <table id="datatable" class="display cols-3 dataTable no-footer" role="grid">
                                                        <thead class="accordion show">
                                                            <tr role="row">
                                                                <th id="view-field-fund-reports-name-table-column" class="views-field views-field-field-fund-reports-name sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="Báo Cáo Quỹ">{{ __('fund-reports.fund_report_title') }}</th>
                                                                <th class="views-align-center views-field views-field-field-fund-reports-published-dat views-align-center sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                                <th class="views-align-right views-field views-field-field-fund-reports-file views-align-right sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="datatable_accordion" class="collapse show">
                                                            @foreach ($data as $key => $item)
                                                                <tr role="row" class="<?= ($key % 2 == 0) ? 'odd' : 'even'; ?>">
                                                                    <td headers="view-field-fund-reports-name-table-column" class="views-field views-field-field-fund-reports-name">{{$item->name}}</td>
                                                                    <td class="views-field views-field-field-fund-reports-published-dat views-align-center">{{date('d/m/Y', strtotime($item->published_at))}}</td>
                                                                    <td class="views-field views-field-field-fund-reports-file views-align-right"><a href="{{ json_decode($item->file, true)[0] ?? '' }}"><span>{{ __('fund-reports.download_label') }}</span></a> </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    @endif
                                                </div>
                                                <div class="custom-pagination">
                                                    {{ $data->appends(['search' =>  $search, 'cate' => $cate, 'year' => $year])->links('pagination::bootstrap-4') }}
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
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
