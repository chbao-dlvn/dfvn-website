@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/riskassessment.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/savinggoals.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/open-ended-fund-interest-calculator.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/familybuget.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/financialstrength.css">
@endsection

@section('js')
<script src="/dfvn/modules/calculator/js/financial-strength.js?v=8.7.10"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-10/banner-tool-financial.jpg?itok=FNtEXJof',
 'imgAlt' => __('financial-strength.image_alt'),
 'bannerTitle' =>  __('financial-strength.banner_title'),
])
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="toc-financial">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content13ddec5a-701a-4bbb-95a8-3fe75820e647">
                                            <div class="content">
                                                <div>
                                                    <div class="toc-financial">
                                                        <div class="row">
                                                            <div class="col-xl-12">
                                                                <table class="table table-striped table-responsive">
                                                                    <thead>
                                                                        <tr>
                                                                            <th scope="col" width="60%">{{ __('financial-strength.choose_levels') }}</th>
                                                                            <th scope="col" width="8%">{{ __('financial-strength.never') }}</th>
                                                                            <th scope="col" width="8%">{{ __('financial-strength.rarely') }}</th>
                                                                            <th scope="col" width="8%">{{ __('financial-strength.sometimes') }}</th>
                                                                            <th scope="col" width="8%">{{ __('financial-strength.often') }}</th>
                                                                            <th scope="col" width="8%">{{ __('financial-strength.always') }}</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.sufficient_funds') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.budget_plan') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.expense_tracking') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.organized_documents') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.long_term_savings') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.salary_increase_savings') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.emergency_fund') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.financial_goals') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.savings_rate') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.price_comparison') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.consider_purchase') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.insurance_coverage') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.investment_diversification') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.investment_knowledge') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>{{ __('financial-strength.debt_payment') }}</td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="1">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="2">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="3">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="4">
                                                                                    <span class="checkmark">
                                                                                    </span> </label>
                                                                            </td>
                                                                            <td align="center">
                                                                                <label class="container-radio"><input class="form-check-input" type="radio" value="5" checked="checked">
                                                                                    <span class="checkmark check1">
                                                                                    </span> </label>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div class="btn-result">
                                                                    <button id="btnSubmit">{{ __('financial-strength.btn_submit') }}</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var analysis_results = "{{ __('financial-strength.analysis_results') }}";
                                                        var ptsLabel = "{{ __('financial-strength.pts') }}";
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contente487a482-1a39-4587-8a7e-4956bc9896f0">
                                            <div class="content">
                                                <div>
                                                    <div class="toc-financial">
                                                        <div class="row saving">
                                                            <div class="col-xl-12">
                                                                <h4 id="final-result-title"></h4>
                                                                <div id="final-result-value" class="saving-percent">
                                                                    <h1 id="final-result-percent"></h1>
                                                                    <p id="final-result"></p>
                                                                </div>
                                                                <div id="strengthHr"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var financialResult;
                                                        financialResult = [
                                                            ["Min", "Max", "Description"],
                                                            ["1", "29", "{!! __('financial-strength.description1') !!}"],
                                                            ["30", "44", "{!! __('financial-strength.description2') !!}"],
                                                            ["45", "59", "{!! __('financial-strength.description3') !!}"],
                                                            ["60", "75", "{!! __('financial-strength.description4') !!}"]
                                                        ];
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content3d28368b-48fd-415d-b761-dc791bc9d772">
                                            <div class="saving link-financial">
                                                <div>
                                                    <p>{{ __('financial-strength.description') }}</p>
                                                </div>
                                                <div>
                                                    <div class="saving toc-link" id="resultLink">
                                                        <a href="{{$lang}}/learning-to-invest/tools-and-calculators/risk-assessment">{{ __('financial-strength.saving-toc-link') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content8a7ed80a-9bd0-447f-98f0-4c1823957b17">
                                            <div class="saving">
                                                <div class="content-basic">
                                                    <div>
                                                        <hr>
                                                        <p style="font-size:14px;">
                                                            <em>
                                                                <strong>{{ __('financial-strength.note') }}</strong>&nbsp;{{ __('financial-strength.tool_description') }}
                                                                {{ __('financial-strength.consult_expert') }}
                                                            </em>
                                                        </p>
                                                    </div>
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
