@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/informationdisclosure.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
@endsection

@section('js')
<script src="/dfvn/themes/dfvn/js/information-disclosure.js"></script>
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div class="info-disclosure">
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                                @include('layouts/common/investor-relations/dfvn-information-disclosure-breadcrumb')
                                @include('layouts/common/investor-relations/dfvn-menu-left')
                                <div class="group-middle fundmanagement-content">
                                    <div class="block-region-middle">
                                        <div class="views-element-container block block-views block-views-blockinformation-disclosure--block-1">
                                            <div class="information-disclosure">
                                                <div class="js-view-dom-id-167387549aa5831b96b0598f6c383d4283e2a7baebc78d00f5d1ea810520b7dd">
                                                    <form class="views-exposed-form bef-exposed-form" data-bef-auto-submit-full-form="" data-drupal-selector="views-exposed-form-information-disclosure-block-1" action="/investor-relations/information-disclosure/dfvn" method="get" id="views-exposed-form-information-disclosure--block-1" accept-charset="UTF-8">
                                                        <div class="js-form-item form-item js-form-type-select form-item-field-disclosure-categor js-form-item-field-disclosure-categor">
                                                            <label for="edit-field-disclosure-categor">{{ __('information-disclosure-dfvn.select_category_label') }}</label>
                                                            <select data-drupal-selector="edit-field-disclosure-categor" id="edit-field-disclosure-categor" name="field_disclosure_categor" class="form-select input-forcus">
                                                                <option value="All" @if($cate=='All' ) selected @endif>{{ __('information-disclosure-dfvn.option_all') }}</option>
                                                                <option value="1" @if($cate==1) selected @endif>{{ __('information-disclosure-dfvn.option_abnormal') }}</option>
                                                                <option value="2" @if($cate==2) selected @endif>{{ __('information-disclosure-dfvn.option_regular') }}</option>
                                                            </select>
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-select form-item-field-disclosure-year js-form-item-field-disclosure-year">
                                                            <label for="edit-field-disclosure-year">{{ __('information-disclosure-dfvn.year_label') }}</label>
                                                            <select data-drupal-selector="edit-field-disclosure-year" id="edit-field-disclosure-year" name="field_disclosure_year" class="form-select input-forcus">
                                                                <option value="All" @if($year=='All' ) selected @endif>{{ __('information-disclosure-dfvn.option_all') }}</option>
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
                                                        <input data-drupal-selector="edit-anon-token" type="hidden" name="anon_token" value="pGJb_EhlkOe9WPO7WfW6yW_k-EOp0zHUmLl7Ni65D5M">
                                                        <input data-bef-auto-submit-click="" class="js-hide button js-form-submit form-submit" data-drupal-selector="edit-submit-information-disclosure-" type="submit" id="edit-submit-information-disclosure-" value="Apply">
                                                    </form>
                                                    <div id="datatable_wrapper" class="dataTables_wrapper no-footer">
                                                        <div id="datatable_filter" class="dataTables_filter">
                                                            <label>{{ __('information-disclosure-dfvn.search_label') }}
                                                                <input type="search" class="input-forcus" id="search-disclosure-info" name="search-disclosure-info" value="{{ $search }}" placeholder="{{ __('information-disclosure-dfvn.search_placeholder') }}" aria-controls="datatable" class="input_forcus">
                                                                <button type="button" class="filter-btn input-forcus"></button>
                                                            </label>
                                                        </div>
                                                        <table id="datatable" class="display cols-3 dataTable no-footer" role="grid">
                                                            <thead class="accordion show">
                                                                <tr role="row">
                                                                    <th id="view-title-table-column" class="views-field views-field-title sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="{{ __('information-disclosure-dfvn.title-'.$fund) }}">{{ __('information-disclosure-dfvn.title-'.$fund) }}</th>
                                                                    <th class="views-align-center views-field views-field-field-disclosure-date views-align-center sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                                    <th class="views-align-right views-field views-field-field-disclosure-link views-align-right sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label=""></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="datatable_accordion" class="collapse show">
                                                                @if ($listInfomationDisclosure->isEmpty())
                                                                <tr class="odd"><td valign="top" colspan="3" class="dataTables_empty">{{ __('information-disclosure-dfvn.empty_data') }}</td></tr>
                                                                @else
                                                                    @foreach ($listInfomationDisclosure as $infomationDisclosureItem)
                                                                    <tr role="row" class="odd">
                                                                        <td headers="view-title-table-column" class="views-field views-field-title">{{$infomationDisclosureItem->name}}</td>
                                                                        <td class="views-field views-field-field-disclosure-date views-align-center">{{date('d/m/Y', strtotime($infomationDisclosureItem->document_date))}}</td>
                                                                        <td class="views-field views-field-field-disclosure-link views-align-right">
                                                                            @if (!empty($lang))
                                                                                <a href="{{ route('frontend.informationDisclosureDFVNDetailLang',['id' => $infomationDisclosureItem->infomation_disclosure_id,'lang' => $lang ]) }}">{{ __('information-disclosure-dfvn.view_details') }}</a>
                                                                            @else
                                                                                <a href="{{ route('frontend.informationDisclosureDFVNDetail',['id' => $infomationDisclosureItem->infomation_disclosure_id]) }}">{{ __('information-disclosure-dfvn.view_details') }}</a>
                                                                            @endif     
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="custom-pagination">
                                                        {{ $listInfomationDisclosure->appends(['search' =>  $search, 'cate' => $cate, 'year' => $year])->links('pagination::bootstrap-4') }}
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
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
