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
@endsection

@section('js')
<script src="/dfvn/modules/calculator/js/budget-calculator.js"></script>
<script src="/dfvn/modules/calculator/js/autonum_min.js"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-tool-budget.jpg?itok=8my4ZTY8',
 'imgAlt' => __('family-budget.image_alt'),
 'bannerTitle' =>  __('family-budget.banner_title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="invest-content">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content56224dbd-5250-4274-83de-f35e8e2bfbf8 invest-content">
                                            <div class="content">
                                                <div>
                                                    <div class="row">
                                                        <div class="col-xl-6">
                                                            <div class="family-budget-cls">
                                                                <div>
                                                                    <h3>{{ __('family-budget.title_income') }}</h3>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.monthly_income_label') }}</label>
                                                                        <input type="text" id="monthly-income" class="form-control" data-symbol="VNĐ" value="17500000">
                                                                    </div>
                                                                    <h3>{{ __('family-budget.title_expenses') }}</h3>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.housing_expenses_label') }}</label>
                                                                        <input type="text" id="inp2" class="form-control" data-thousands="," data-symbol="VNĐ" value="2300000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.food_expenses_label') }}</label>
                                                                        <input type="text" id="inp3" class="form-control" data-thousands="," data-symbol="VNĐ" value="1500000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.transport_expenses_label') }}</label>
                                                                        <input type="text" id="inp4" class="form-control" data-thousands="," data-symbol="VNĐ" value="800000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.clothing_expenses_label') }}</label>
                                                                        <input type="text" id="inp5" class="form-control" data-thousands="," data-symbol="VNĐ" value="1000000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.healthcare_expenses_label') }}</label>
                                                                        <input type="text" id="inp6" class="form-control" data-thousands="," data-symbol="VNĐ" value="2000000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.insurance_expenses_label') }}</label>
                                                                        <input type="text" id="inp7" class="form-control" data-thousands="," data-symbol="VNĐ" value="500000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.entertainment_expenses_label') }}</label>
                                                                        <input type="text" id="inp8" class="form-control" data-thousands="," data-symbol="VNĐ" value="1000000">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>{{ __('family-budget.debt_reduction_label') }}</label>
                                                                        <input type="text" id="inp9" class="form-control" data-thousands="," data-symbol="VNĐ" value="1000000">
                                                                    </div>
                                                                </div>
                                                                <div id="error-message-budget"></div>
                                                                <div class="btn-result"><button id="btnSubmit">{{ __('family-budget.see_result') }}</button></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var expense = "{{ __('family-budget.expense') }}";
                                                        var rateOnTotalNetIncome = "{{ __('family-budget.rate_on_total_net_income') }}";
                                                        var lowestSuggestedRate = "{{ __('family-budget.lowest_suggested_rate') }}";
                                                        var highestSuggestedRate = "{{ __('family-budget.highest_suggested_rate') }}";

                                                        var finalResultTitle = "{{ __('family-budget.monthly_savings_against_income') }}";
                                                        var analysisResultsTitle = "{{ __('family-budget.analysis_results') }}";
                                                        var monthlyIncomeTitle = "{{ __('family-budget.monthly_income') }}";
                                                        var expenseTitle = "{{ __('family-budget.expense') }}";
                                                        var savingsTitle = "{{ __('family-budget.savings') }}";


                                                        var markup = [
                                                            ["\ufeffDisplayed Text", " Default Value", " Min Value", " Max Value", " Format"],
                                                            ["{{ __('family-budget.increase_income') }}", "17500000", "0", "10", "VND"],
                                                            ["{{ __('family-budget.house_and_expenses') }}", "2300000", "15", "30", "VND"],
                                                            ["{{ __('family-budget.food') }}", "1500000", "10", "20", "VND"],
                                                            ["{{ __('family-budget.transportation') }}", "800000", "10", "15", "VND"],
                                                            ["{{ __('family-budget.clothing') }}", "1000000", "3", "7", "VND"],
                                                            ["{{ __('family-budget.healthcare') }}", "2000000", "3", "7", "VND"],
                                                            ["{{ __('family-budget.insurance') }}", "500000", "3", "5", "VND"],
                                                            ["{{ __('family-budget.entertainment') }}", "1000000", "5", "15", "VND"],
                                                            ["{{ __('family-budget.loan_repayment') }}", "1000000", "3", "7", "VND"]
                                                        ];

                                                        var budget = {};
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content83c4bdb9-1b43-4a87-9d95-a104ce1972c7 invest-content">
                                            <div class="content">
                                                <div>
                                                    <div class="row analysis-result">
                                                        <div class="col-xl-12">
                                                            <h3 id="result-title">{{ __('family-budget.result_title') }}</h3>
                                                        </div>
                                                        <div class="col-xl-4">
                                                            <div class="result">
                                                                <h4 id="total-income-title">{{ __('family-budget.total_income_title') }}</h4>
                                                                <p id="total-income-value">{{ __('family-budget.total_income_value') }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-4">
                                                            <div class="result">
                                                                <h4 id="total-expense-title">{{ __('family-budget.total_expense_title') }}</h4>
                                                                <p id="total-expense-value">{{ __('family-budget.total_expense_value') }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-4">
                                                            <div class="result">
                                                                <h4 id="total-savings-title">{{ __('family-budget.total_savings_title') }}</h4>
                                                                <p id="total-savings-value">{{ __('family-budget.total_savings_value') }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-xl-12">
                                                            <div class="table-responsive">
                                                            <table id="budget-result-table" border="2" class="table table-striped table-analysis" style="display: table;">
                                                                <thead>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.table_chi_phi') }}</td>
                                                                        <td>{{ __('family-budget.table_ty_le_tong_thu_nhap') }}</td>
                                                                        <td>{{ __('family-budget.table_ty_le_de_xuat_thap_nhat') }}</td>
                                                                        <td>{{ __('family-budget.table_ty_le_de_xuat_cao_nhat') }}</td>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr></tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_nha_cua') }}</td>
                                                                        <td id="rate1" style="color: black;">23%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_an_uong') }}</td>
                                                                        <td id="rate2" style="color: black;">15%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_di_lai') }}</td>
                                                                        <td id="rate3" style="color: red;">8%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_quan_ao') }}</td>
                                                                        <td id="rate4" style="color: green;">10%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_cham_soc_suc_khoe') }}</td>
                                                                        <td id="rate5" style="color: green;">20%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_tham_gia_bao_hiem') }}</td>
                                                                        <td id="rate6" style="color: black;">5%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_giai_tri') }}</td>
                                                                        <td id="rate7" style="color: black;">10%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>{{ __('family-budget.category_khoan_vay') }}</td>
                                                                        <td id="rate8" style="color: green;">9%</td>
                                                                        <td>{{ __('family-budget.suggestion_low_rate') }}</td>
                                                                        <td>{{ __('family-budget.suggestion_high_rate') }}</td>
                                                                    </tr>
                                                                    <tr></tr>
                                                                </tbody>
                                                            </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row saving">
                                                        <div class="col-xl-12">
                                                            <h4 id="final-result-titleh4">{{ __('family-budget.saving_title') }}</h4>
                                                            <div id="final-result-value" class="saving-percent">
                                                                <h1 id="final-result-percent">{{ __('family-budget.saving_percent') }}</h1>
                                                                <p id="final-result">{{ __('family-budget.saving_message') }}</p>
                                                            </div>
                                                            <div id="familyHr">
                                                                <hr>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var budgetResult;
                                                        budgetResult = [
                                                            ["\ufeffMin", "Max", "Description"],
                                                            ["1", "29", "{!! __('family-budget.min_29_description') !!}"],
                                                            ["30", "44", "{!! __('family-budget.30_44_description') !!}"],
                                                            ["45", "59", "{!! __('family-budget.45_59_description') !!}"],
                                                            ["60", "75", "{!! __('family-budget.60_75_description') !!}"]
                                                        ];
                                                        console.log()
                                                        document.getElementById("budget-result-table").style.display = "none";
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contente11b9faf-c283-41a3-b9bb-44b8ff97f57a saving">
                                            <div class="link-family">
                                                <div>
                                                    <p>{{ __('family-budget.investment_info') }}</p>
                                                </div>
                                                <div>
                                                    <div class="saving toc-link" id="resultLink">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('family-budget.dfvn_caf_link') }}</a>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('family-budget.dfvn_fix_link') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content3c54a4aa-4f4e-4ab9-bf24-27bb4b57a6d8 saving">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <hr>
                                                        <p style="font-size:14px;">
                                                            <em><strong>{{ __('family-budget.note_title') }}</strong>&nbsp;{{ __('family-budget.note_content') }}</em>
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
